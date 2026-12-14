<?php

namespace KwtSMS\Laravel\Facades;

use Illuminate\Support\Facades\Facade;
use KwtSMS\Laravel\Services\SmsSender;

/**
 * KwtSms Facade
 *
 * Provides static access to the SmsSender service.
 *
 * Usage:
 *   KwtSms::send('965XXXXXXXX', 'Your message here');
 *   KwtSms::send(['965XXXXXXXX', '965XXXXXXXX'], 'Bulk message');
 *   (Examples use the placeholder 965XXXXXXXX, not a real mobile number.)
 *
 * @see SmsSender
 *
 * @method static array send(string|array $recipients, string $message, ?string $sender = null, array $options = [])
 */
class KwtSms extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return SmsSender::class;
    }
}
