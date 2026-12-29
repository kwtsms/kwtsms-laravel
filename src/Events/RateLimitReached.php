<?php

namespace KwtSMS\Laravel\Events;

use Illuminate\Foundation\Events\Dispatchable;

/** An SMS was blocked by the per-IP or per-phone hourly limit. */
class RateLimitReached
{
    use Dispatchable;

    /** @param 'ip'|'phone' $scope */
    public function __construct(
        public readonly string $scope,
    ) {}
}
