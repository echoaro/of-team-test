<?php

namespace App\Domains\Sale\Jobs;

use App\Domains\Creator\Actions\RefreshCreators;
use App\Domains\Creator\Contracts\AccountProvider;
use App\Domains\Creator\Models\Creator;
use App\Exceptions\ProviderException;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

final class DispatchSalesSyncJob implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public int $timeout = 120;

    public int $uniqueFor = 300;

    public function handle(RefreshCreators $refreshCreators, AccountProvider $accounts): void
    {
        if (! $accounts->isConfigured()) {
            return;
        }

        try {
            $refreshCreators();
        } catch (ProviderException $exception) {
            report($exception);
        }

        Creator::query()
            ->where('is_connected', true)
            ->pluck('id')
            ->each(fn (int $creatorId) => SyncCreatorSalesJob::dispatch($creatorId));
    }
}
