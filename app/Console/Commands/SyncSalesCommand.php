<?php

namespace App\Console\Commands;

use App\Domains\Sale\Jobs\DispatchSalesSyncJob;
use Illuminate\Console\Command;

class SyncSalesCommand extends Command
{
    protected $signature = 'sales:sync';

    protected $description = 'Sync new sales for every connected model';

    public function handle(): int
    {
        DispatchSalesSyncJob::dispatch();
        $this->components->info('Sales sync queued. Horizon will process it.');

        return self::SUCCESS;
    }
}
