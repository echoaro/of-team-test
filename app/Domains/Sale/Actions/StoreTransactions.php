<?php

namespace App\Domains\Sale\Actions;

use App\Domains\Creator\Models\Creator;
use App\Domains\Sale\Events\SalesChanged;
use App\Domains\Sale\Models\Sale;
use App\Domains\Shift\Data\ShiftSchedule;

final class StoreTransactions
{
    private const array UPDATABLE = [
        'status',
        'gross_cents',
        'sold_at',
        'shift',
        'shift_date',
    ];

    public function __construct(
        private readonly ShiftSchedule $schedule,
    ) {}

    public function __invoke(Creator $creator, array $transactions): void
    {
        $rows = [];

        foreach ($transactions as $transaction) {
            $assignment = $this->schedule->assign($transaction->createdAt);

            $rows[$transaction->id] = [
                'creator_id' => $creator->id,
                'external_id' => $transaction->id,
                'status' => $transaction->status->value,
                'gross_cents' => $transaction->grossCents,
                'sold_at' => $transaction->createdAt->format('Y-m-d H:i:s'),
                'shift' => $assignment->shift->id,
                'shift_date' => $assignment->date,
            ];
        }

        if ($rows === []) {
            return;
        }

        $previousDates = $creator->sales()
            ->whereIn('external_id', array_keys($rows))
            ->distinct()
            ->pluck('shift_date')
            ->all();

        Sale::upsert(array_values($rows), ['creator_id', 'external_id'], self::UPDATABLE);

        SalesChanged::dispatch($creator->id, array_values(array_unique([
            ...array_column($rows, 'shift_date'),
            ...$previousDates,
        ])));
    }
}
