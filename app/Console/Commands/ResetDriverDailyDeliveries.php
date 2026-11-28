<?php

namespace App\Console\Commands;

use App\Models\Driver;
use Illuminate\Console\Command;

class ResetDriverDailyDeliveries extends Command
{
    protected $signature = 'drivers:reset-daily-deliveries';

    protected $description = 'Reset daily delivery counters for all drivers at the start of each day.';

    public function handle(): int
    {
        $affected = Driver::query()
            ->where('daily_deliveries', '>', 0)
            ->update(['daily_deliveries' => 0]);

        $this->info("Reset daily_deliveries counter for {$affected} driver records.");

        return self::SUCCESS;
    }
}
