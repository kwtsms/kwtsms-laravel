<?php

namespace KwtSMS\Laravel\Listeners;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Events\Dispatcher;
use KwtSMS\Laravel\Events\BalanceLow;
use KwtSMS\Laravel\Events\RateLimitReached;
use KwtSMS\Laravel\Events\SmsFailed;
use KwtSMS\Laravel\Events\SmsSent;
use KwtSMS\Laravel\Services\AdminAlerts;

/**
 * Turns package and Laravel authentication events into admin alert SMS.
 *
 * AdminAlerts checks the 'admin_alerts' setting and the cooldown before it sends.
 */
class KwtSmsEventSubscriber
{
    public function __construct(private readonly AdminAlerts $alerts) {}

    /**
     * @return array<class-string, string>
     */
    public function subscribe(Dispatcher $events): array
    {
        return [
            Registered::class => 'handleUserRegistered',
            PasswordReset::class => 'handlePasswordReset',
            BalanceLow::class => 'handleBalanceLow',
            SmsFailed::class => 'handleSmsFailed',
            SmsSent::class => 'handleSmsSent',
            RateLimitReached::class => 'handleRateLimitReached',
        ];
    }

    public function handleUserRegistered(Registered $event): void
    {
        $this->alerts->raise('user_registered', 'user_registered', [], 'kwtsms::admin.alert_user_registered', 0);
    }

    public function handlePasswordReset(PasswordReset $event): void
    {
        // The customer code template also uses the event password_reset: the alert never sends that text.
        $this->alerts->raise('password_reset', 'password_reset_alert', [], 'kwtsms::admin.alert_password_reset', 0);
    }

    public function handleBalanceLow(BalanceLow $event): void
    {
        $this->alerts->lowBalance($event->currentBalance);
    }

    public function handleSmsFailed(SmsFailed $event): void
    {
        $this->alerts->sendFailed($event->errorCode);
    }

    public function handleSmsSent(SmsSent $event): void
    {
        $this->alerts->gatewayBack();
    }

    public function handleRateLimitReached(RateLimitReached $event): void
    {
        $this->alerts->rateLimited();
    }
}
