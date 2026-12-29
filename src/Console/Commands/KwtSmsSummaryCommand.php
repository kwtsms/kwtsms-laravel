<?php

namespace KwtSMS\Laravel\Console\Commands;

use Illuminate\Console\Command;
use KwtSMS\Laravel\Services\AdminAlerts;

class KwtSmsSummaryCommand extends Command
{
    protected $signature = 'kwtsms:summary';

    protected $description = 'Send the daily summary SMS to the admin phone, when the alert is on';

    public function handle(AdminAlerts $alerts): int
    {
        $alerts->dailySummary();

        return self::SUCCESS;
    }
}
