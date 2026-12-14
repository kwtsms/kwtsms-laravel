<?php

namespace KwtSMS\Laravel\Tests\Feature;

use Illuminate\Support\Facades\Http;
use KwtSMS\Laravel\Services\BalanceService;
use KwtSMS\Laravel\Tests\TestCase;

/**
 * A failing balance sync must not call the balance API on every send: after a try, the next waits 15 minutes.
 */
class BalanceSyncBackoffTest extends TestCase
{
    public function test_failed_sync_is_not_retried_within_15_minutes(): void
    {
        Http::fake(['*' => Http::response(['result' => 'ERROR', 'code' => 'ERR003', 'description' => 'Authentication error'])]);
        $service = app(BalanceService::class);

        $service->getCachedOrSync();
        $service->getCachedOrSync();
        $service->getCachedOrSync();
        Http::assertSentCount(1);

        $this->travel(14)->minutes();
        $service->getCachedOrSync();
        Http::assertSentCount(1);

        $this->travel(2)->minutes();
        $service->getCachedOrSync();
        Http::assertSentCount(2);
    }

    public function test_successful_sync_is_used_until_stale(): void
    {
        Http::fake(['*' => Http::response(['result' => 'OK', 'available' => 120, 'purchased' => 500])]);
        $service = app(BalanceService::class);

        $this->assertSame(120.0, $service->getCachedOrSync());
        $this->travel(23)->hours();
        $this->assertSame(120.0, $service->getCachedOrSync());
        Http::assertSentCount(1);

        $this->travel(2)->hours();
        $service->getCachedOrSync();
        Http::assertSentCount(2);
    }
}
