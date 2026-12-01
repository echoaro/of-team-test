<?php

namespace App\Providers;

use App\Domains\Creator\Contracts\AccountProvider;
use App\Domains\Creator\Services\FansApi\FansApiAccountProvider;
use App\Domains\FansApi\Services\FansApiConnector;
use App\Domains\Sale\Contracts\TransactionProvider;
use App\Domains\Sale\Services\FansApi\FansApiTransactionProvider;
use App\Domains\Shift\Data\ShiftSchedule;
use Illuminate\Support\ServiceProvider;

class DomainServiceProvider extends ServiceProvider
{
    public array $bindings = [
        AccountProvider::class => FansApiAccountProvider::class,
        TransactionProvider::class => FansApiTransactionProvider::class,
    ];

    public function register(): void
    {
        $this->app->singleton(ShiftSchedule::class, fn (): ShiftSchedule => ShiftSchedule::fromConfig(
            config()->string('app.timezone'),
            config()->array('sales.shifts'),
        ));

        $this->app->singleton(FansApiConnector::class);
    }
}
