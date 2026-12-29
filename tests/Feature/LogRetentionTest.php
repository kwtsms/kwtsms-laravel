<?php

namespace KwtSMS\Laravel\Tests\Feature;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use KwtSMS\Laravel\Models\KwtSmsLog;
use KwtSMS\Laravel\Tests\TestCase;

class LogRetentionTest extends TestCase
{
    use RefreshDatabase;

    private function log(int $daysOld): void
    {
        $log = new KwtSmsLog(['recipient' => '965XXXXXXXX', 'message' => 'Test', 'status' => 'sent', 'recipient_type' => 'customer']);
        $log->created_at = now()->subDays($daysOld);
        $log->save();
    }

    private function prune(): int
    {
        $this->artisan('model:prune', ['--model' => [KwtSmsLog::class]])->assertSuccessful();

        return KwtSmsLog::count();
    }

    public function test_logs_older_than_the_setting_are_deleted(): void
    {
        config(['kwtsms.log_retention_days' => 30]);
        $this->log(31);
        $this->log(29);

        $this->assertSame(1, $this->prune());
    }

    public function test_default_is_90_days_and_zero_keeps_all(): void
    {
        $this->log(91);
        $this->log(89);
        config(['kwtsms.log_retention_days' => 0]);
        $this->assertSame(2, $this->prune());

        config(['kwtsms.log_retention_days' => 90]);
        $this->assertSame(1, $this->prune());
    }

    public function test_the_scheduler_runs_the_cleanup_daily(): void
    {
        $events = array_filter(
            $this->app->make(Schedule::class)->events(),
            fn ($event) => str_contains((string) $event->command, 'model:prune') && str_contains((string) $event->command, 'KwtSmsLog')
        );

        $this->assertCount(1, $events);
        $this->assertSame('15 3 * * *', reset($events)->expression);
    }
}
