<?php

namespace KwtSMS\Laravel\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use KwtSMS\Laravel\Models\KwtSmsLog;
use KwtSMS\Laravel\Models\KwtSmsSetting;
use KwtSMS\Laravel\Models\KwtSmsTemplate;

/**
 * SMS alerts to the admin phone, switched on the Admin Alerts page.
 *
 * Each alert costs credits, so one alert type is sent at most once per cooldown.
 */
class AdminAlerts
{
    private const OUTAGE_KEY = 'kwtsms:alert:outage';

    /** An alert that fails must not raise the next alert. */
    private bool $sending = false;

    public function __construct(private readonly SmsSender $sender) {}

    public function lowBalance(float $balance): void
    {
        $this->raise('low_balance', 'low_balance_alert', ['current_balance' => $balance],
            'kwtsms::admin.alert_low_balance', 20 * 3600);
    }

    public function sendFailed(?string $code): void
    {
        // No code or ERR999 means the gateway did not answer: no SMS can leave now, tell the admin after it is back.
        if ($code === null || $code === '' || $code === 'ERR999') {
            if ($this->enabled('api_error') && ! $this->sending) {
                Cache::add(self::OUTAGE_KEY, now()->format('Y-m-d H:i'), 7 * 86400);
            }

            return;
        }

        $this->raise('send_failure', 'send_failure', ['error_code' => $code],
            'kwtsms::admin.alert_send_failure');
    }

    /** The gateway answered again: report the outage once. */
    public function gatewayBack(): void
    {
        $since = $this->sending ? null : Cache::pull(self::OUTAGE_KEY);

        if (is_string($since)) {
            $this->raise('api_error', 'api_error', ['since' => $since],
                'kwtsms::admin.alert_api_error');
        }
    }

    public function rateLimited(): void
    {
        $this->raise('otp_flood', 'otp_flood', [],
            'kwtsms::admin.alert_otp_flood');
    }

    /** Yesterday in the app time zone. */
    public function dailySummary(): void
    {
        $day = now()->subDay();
        $logs = KwtSmsLog::query()->whereBetween('created_at', [$day->copy()->startOfDay(), $day->copy()->endOfDay()]);

        $this->raise('daily_summary', 'daily_summary', [
            'date' => $day->toDateString(),
            'sent' => (clone $logs)->where('status', 'sent')->count(),
            'failed' => (clone $logs)->where('status', 'failed')->count(),
            'balance' => KwtSmsSetting::get('balance_available') ?? '-',
        ], 'kwtsms::admin.alert_daily_summary');
    }

    /**
     * Send one alert, when it is on and its cooldown (seconds) is over.
     *
     * @param  array<string, scalar>  $data  Values for the template and for the built-in text.
     */
    public function raise(string $type, string $templateEvent, array $data, string $fallback, int $cooldown = 3600): void
    {
        if ($this->sending || ! $this->enabled($type)) {
            return;
        }

        $phone = (string) KwtSmsSetting::get('admin_phone', '');
        if ($phone === '' || ($cooldown > 0 && ! Cache::add('kwtsms:alert:'.$type, 1, $cooldown))) {
            return;
        }

        $this->sending = true;
        try {
            $this->sender->send($phone, $this->message($templateEvent, $data, $fallback), null, [
                'event_type' => $type,
                'recipient_type' => 'admin',
            ]);
        } catch (\Throwable $e) {
            Log::error('KwtSMS: admin alert not sent', ['event_type' => $type, 'error' => $e->getMessage()]);
        } finally {
            $this->sending = false;
        }
    }

    private function enabled(string $type): bool
    {
        $alerts = KwtSmsSetting::get('admin_alerts', []);

        return is_array($alerts) && ! empty($alerts[$type]);
    }

    /**
     * The active template in the app locale, then English, then the built-in text.
     *
     * @param  array<string, scalar>  $data
     */
    private function message(string $event, array $data, string $fallback): string
    {
        foreach (array_unique([app()->getLocale(), 'en']) as $locale) {
            $template = KwtSmsTemplate::query()->forEvent($event, $locale)->active()->first();
            if ($template !== null) {
                return $template->render($data + ['app_name' => (string) config('app.name')]);
            }
        }

        return (string) __($fallback, $data);
    }
}
