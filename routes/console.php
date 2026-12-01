<?php

use App\Domains\Sale\Jobs\DispatchSalesSyncJob;
use Illuminate\Support\Facades\Schedule;

Schedule::job(new DispatchSalesSyncJob)
    ->cron(sprintf('*/%d * * * *', config()->integer('sales.sync.interval_minutes')))
    ->name('sales:sync');
