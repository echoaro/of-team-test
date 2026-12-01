<?php

namespace App\Domains\Creator\Actions;

use App\Domains\Creator\Contracts\AccountProvider;
use App\Domains\Creator\Models\Creator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

final class RefreshCreators
{
    private const string REFRESHED_KEY = 'creators:refreshed';

    public function __construct(
        private readonly AccountProvider $accounts,
    ) {}

    public function __invoke(): bool
    {
        if (Cache::has(self::REFRESHED_KEY) && Creator::query()->exists()) {
            return false;
        }

        $accounts = $this->accounts->accounts();

        DB::transaction(fn () => $this->store($accounts));

        Cache::put(
            self::REFRESHED_KEY,
            true,
            now()->addMinutes(config()->integer('sales.sync.accounts_refresh_minutes')),
        );

        return true;
    }

    private function store(array $accounts): void
    {
        $rows = [];

        foreach ($accounts as $account) {
            $rows[$account->id] = [
                'external_id' => $account->id,
                'name' => $account->name,
                'is_connected' => $account->isAuthenticated,
            ];
        }

        if ($rows !== []) {
            Creator::upsert(array_values($rows), ['external_id'], ['name', 'is_connected']);
        }

        Creator::query()
            ->whereNotIn('external_id', array_keys($rows))
            ->update(['is_connected' => false]);
    }
}
