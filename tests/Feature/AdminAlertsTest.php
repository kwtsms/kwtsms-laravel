<?php

namespace KwtSMS\Laravel\Tests\Feature;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use KwtSMS\Laravel\Events\BalanceLow;
use KwtSMS\Laravel\Events\RateLimitReached;
use KwtSMS\Laravel\Events\SmsFailed;
use KwtSMS\Laravel\Models\KwtSmsSetting;
use KwtSMS\Laravel\Models\KwtSmsTemplate;
use KwtSMS\Laravel\Services\AdminAlerts;
use KwtSMS\Laravel\Services\SmsSender;
use KwtSMS\Laravel\Tests\TestCase;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;

class AdminAlertsTest extends TestCase
{
    use RefreshDatabase;

    /** @var list<string> */
    private array $sent = [];

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        $sender = Mockery::mock(SmsSender::class);
        $sender->shouldReceive('send')->andReturnUsing(function ($to, $message) {
            $this->sent[] = $message;

            return ['result' => 'OK'];
        });
        $this->app->instance(AdminAlerts::class, new AdminAlerts($sender));
        KwtSmsSetting::set('admin_phone', '96550000000');
    }

    public function test_many_registrations_send_one_alert(): void
    {
        KwtSmsSetting::set('admin_alerts', ['user_registered' => '1', 'password_reset' => '1']);
        $user = new User;
        for ($i = 0; $i < 5; $i++) {
            event(new Registered($user));
            event(new PasswordReset($user));
        }
        $this->assertCount(2, $this->sent);
    }

    /** @return array<string, array{string, object}> */
    public static function alerts(): array
    {
        return [
            'low_balance' => ['low_balance', new BalanceLow(12.0, 50.0)],
            'send_failure' => ['send_failure', new SmsFailed('96550000000', 'x', 'ERR008', 'x')],
            'otp_flood' => ['otp_flood', new RateLimitReached('phone')],
        ];
    }

    #[DataProvider('alerts')]
    public function test_alert_is_sent_once_and_only_when_on(string $type, object $event): void
    {
        event($event);
        $this->assertSame([], $this->sent);

        KwtSmsSetting::set('admin_alerts', [$type => '1']);
        event($event);
        event($event);
        $this->assertCount(1, $this->sent);
        $this->assertStringNotContainsString('kwtsms::', $this->sent[0]);
        $this->assertDoesNotMatchRegularExpression('/:[a-z_]+/', $this->sent[0]);
    }

    public function test_outage_is_reported_after_the_gateway_answers(): void
    {
        KwtSmsSetting::set('admin_alerts', ['api_error' => '1', 'send_failure' => '1']);
        $alerts = $this->app->make(AdminAlerts::class);
        $alerts->sendFailed('ERR999');
        $this->assertSame([], $this->sent);
        $alerts->gatewayBack();
        $alerts->gatewayBack();
        $this->assertCount(1, $this->sent);
    }

    public function test_summary_command_sends_in_arabic(): void
    {
        KwtSmsSetting::set('admin_alerts', ['daily_summary' => '1']);
        $this->app->setLocale('ar');
        $this->artisan('kwtsms:summary')->assertSuccessful();
        $this->assertStringContainsString('ملخص', $this->sent[0]);
    }

    public function test_no_phone_no_alert(): void
    {
        KwtSmsSetting::set('admin_phone', '');
        KwtSmsSetting::set('admin_alerts', ['low_balance' => '1']);
        event(new BalanceLow(1.0, 50.0));
        $this->assertSame([], $this->sent);
    }

    /** All toggles off is saved as an empty list and must turn the events off. */
    public function test_event_toggles(): void
    {
        KwtSmsTemplate::query()->delete();
        foreach (['otp', 'my_own_event'] as $event) {
            KwtSmsTemplate::create(['name' => $event, 'event_type' => $event, 'locale' => 'en', 'body' => 'Hi', 'is_active' => true]);
        }
        $sender = Mockery::mock(SmsSender::class)->makePartial();
        $calls = 0;
        $sender->shouldReceive('send')->andReturnUsing(function () use (&$calls) {
            $calls++;

            return ['result' => 'OK'];
        });

        $sender->sendForEvent('otp', '96550000000');
        $this->assertSame(1, $calls, 'never saved: on');

        KwtSmsSetting::set('integrations', []);
        $sender->sendForEvent('otp', '96550000000');
        $this->assertSame(1, $calls, 'all off');

        $sender->sendForEvent('my_own_event', '96550000000');
        $this->assertSame(2, $calls, 'not on the page: allowed');
    }

    public function test_language_files_have_the_same_keys(): void
    {
        foreach (['admin', 'kwtsms'] as $file) {
            $en = require __DIR__."/../../resources/lang/en/$file.php";
            $ar = require __DIR__."/../../resources/lang/ar/$file.php";
            $this->assertSame(array_keys($en), array_keys($ar));
        }
    }
}
