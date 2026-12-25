<?php

namespace KwtSMS\Laravel\Tests\Feature;

use Illuminate\Support\Facades\DB;
use KwtSMS\KwtSMS;
use KwtSMS\Laravel\Models\KwtSmsLog;
use KwtSMS\Laravel\Models\KwtSmsSetting;
use KwtSMS\Laravel\Services\SmsSender;
use KwtSMS\Laravel\Tests\TestCase;

/** Verification codes are sent in full and hidden in the SMS log. No network: the API client is a fake. */
class LogCodeTest extends TestCase
{
    private int $n = 0;

    /** @return array{0: string, 1: KwtSmsLog} the text given to the API and the log row */
    private function sendAs(string $eventType, string $message): array
    {
        config(['kwtsms.username' => 'laravel_username', 'kwtsms.password' => 'laravel_password']);
        KwtSmsSetting::set('balance_available', 50);
        KwtSmsSetting::set('balance_synced_at', now()->toIso8601String());

        $fake = new class('u', 'p') extends KwtSMS
        {
            public string $sent = '';

            public function send($mobile, string $message, ?string $sender = null, ?string $clientRef = null): array
            {
                $this->sent = $message;

                return ['result' => 'OK', 'msg-id' => 'x', 'numbers' => 1, 'points-charged' => 1, 'balance-after' => 49];
            }
        };
        $sender = app(SmsSender::class);
        (new \ReflectionProperty($sender, 'client'))->setValue($sender, $fake);
        // A new number each time: the per-number limit would stop the later sends.
        $sender->send('9655000000'.$this->n++, $message, null, ['event_type' => $eventType]);

        return [$fake->sent, KwtSmsLog::query()->latest('id')->firstOrFail()];
    }

    public function test_codes_are_hidden_in_the_log_only(): void
    {
        foreach (['otp', 'cod_otp', 'password_reset'] as $event) {
            foreach (['Your code is 482915. Valid for 5 minutes.', 'رمزك 482915 صالح 5 دقائق'] as $text) {
                [$sent, $log] = $this->sendAs($event, $text);
                $this->assertStringContainsString('482915', $sent);
                $this->assertStringNotContainsString('482915', $log->message);
                $this->assertStringContainsString('***', $log->message);
                $this->assertStringNotContainsString('482915', (string) json_encode($log->api_request));
                $this->assertSame('9655000000'.($this->n - 1), $log->recipient);
            }
        }
    }

    public function test_old_rows_are_hidden_by_the_migration(): void
    {
        [, $code] = $this->sendAs('otp', 'x');
        [, $order] = $this->sendAs('order_placed', 'Order 482915 received.');
        $request = json_encode(['mobile' => '96550000000', 'message' => 'Your code is 482915.']);
        DB::table('kwtsms_logs')->where('id', $code->id)->update(['message' => 'Your code is 482915.', 'api_request' => $request]);

        $migration = require __DIR__.'/../../database/migrations/2026_01_02_000004_hide_codes_in_kwtsms_logs.php';
        $migration->up();
        $migration->up();

        $row = DB::table('kwtsms_logs')->find($code->id);
        $this->assertSame('Your code is ***.', $row->message);
        $this->assertSame(['mobile' => '96550000000', 'message' => 'Your code is ***.'], json_decode($row->api_request, true));
        $this->assertStringContainsString('482915', $order->fresh()->message);
    }

    public function test_other_messages_are_logged_in_full(): void
    {
        [, $log] = $this->sendAs('order_placed', 'Order 482915 received.');
        $this->assertStringContainsString('482915', $log->message);
    }
}
