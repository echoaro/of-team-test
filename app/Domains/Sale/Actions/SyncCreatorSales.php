<?php

namespace App\Domains\Sale\Actions;

use App\Domains\Creator\Models\Creator;
use App\Domains\Sale\Contracts\TransactionProvider;
use App\Domains\Sale\Exceptions\StalledSyncException;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

final class SyncCreatorSales
{
    public function __construct(
        private readonly TransactionProvider $provider,
        private readonly StoreTransactions $storeTransactions,
    ) {}

    public function __invoke(Creator $creator): void
    {
        $since = $this->beginOrResumeWalk($creator);

        do {
            $page = $this->provider->transactions($creator->external_id, $since, $creator->sync_marker);

            if ($page->hasMore() && $page->nextMarker === $creator->sync_marker) {
                throw StalledSyncException::markerDidNotAdvance($creator->external_id);
            }

            DB::transaction(function () use ($creator, $page): void {
                ($this->storeTransactions)($creator, $page->transactions);

                $page->hasMore()
                    ? $creator->update(['sync_marker' => $page->nextMarker])
                    : $this->completeWalk($creator);
            });
        } while ($page->hasMore());
    }

    private function beginOrResumeWalk(Creator $creator): CarbonImmutable
    {
        if ($creator->sync_started_at !== null && $creator->sync_since !== null) {
            return $creator->sync_since;
        }

        $now = CarbonImmutable::now();

        $since = $creator->synced_until !== null
            ? $creator->synced_until->subMinutes(config()->integer('sales.sync.overlap_minutes'))
            : $now->subDays(config()->integer('sales.sync.backfill_days'));

        $creator->update([
            'sync_started_at' => $now,
            'sync_since' => $since,
            'sync_marker' => null,
        ]);

        return $since;
    }

    private function completeWalk(Creator $creator): void
    {
        $creator->update([
            'synced_until' => $creator->sync_started_at,
            'sync_started_at' => null,
            'sync_since' => null,
            'sync_marker' => null,
        ]);
    }
}
