<?php

namespace KwtSMS\Laravel\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string|null $message_id
 * @property string $recipient
 * @property string|null $sender_id
 * @property string $message
 * @property string $status
 * @property string|null $event_type
 * @property string $recipient_type
 * @property bool $is_test
 * @property int $pages
 * @property int $numbers_sent
 * @property float $points_charged
 * @property float|null $balance_after
 * @property array|null $api_request
 * @property array|null $api_response
 * @property string|null $error_code
 * @property string|null $error_message
 * @property Carbon|null $sent_at
 */
class KwtSmsLog extends Model
{
    use MassPrunable;

    protected $table = 'kwtsms_logs';

    protected $fillable = [
        'message_id',
        'recipient',
        'sender_id',
        'message',
        'status',
        'event_type',
        'recipient_type',
        'is_test',
        'pages',
        'numbers_sent',
        'points_charged',
        'balance_after',
        'api_request',
        'api_response',
        'error_code',
        'error_message',
        'sent_at',
    ];

    /** Logs older than the retention setting. 0 or less keeps everything. */
    public function prunable(): Builder
    {
        $days = (int) config('kwtsms.log_retention_days', 90);

        return $days > 0
            ? static::query()->where('created_at', '<', now()->subDays($days))
            : static::query()->whereRaw('1 = 0');
    }

    /** A property, not a method: Laravel 10 reads only the property. @var array<string, string> */
    protected $casts = [
        'api_request' => 'array',
        'api_response' => 'array',
        'is_test' => 'boolean',
        'pages' => 'integer',
        'points_charged' => 'float',
        'balance_after' => 'float',
        'sent_at' => 'datetime',
    ];
}
