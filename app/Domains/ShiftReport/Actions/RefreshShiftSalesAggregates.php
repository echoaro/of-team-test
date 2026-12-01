<?php

namespace App\Domains\ShiftReport\Actions;

use App\Domains\Sale\Models\Sale;
use App\Domains\Sale\Models\Scopes\WhereCounted;
use App\Domains\ShiftReport\Models\Scopes\WhereCreatorShiftDates;
use App\Domains\ShiftReport\Models\ShiftSalesDailyAggregate;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

final class RefreshShiftSalesAggregates
{
    private const array COLUMNS = ['creator_id', 'shift_date', 'shift', 'gross_cents', 'created_at', 'updated_at'];

    public function __invoke(int $creatorId, array $shiftDates): void
    {
        if ($shiftDates === []) {
            return;
        }

        $only = new WhereCreatorShiftDates($creatorId, $shiftDates);
        $now = CarbonImmutable::now()->format('Y-m-d H:i:s');

        DB::transaction(function () use ($only, $now): void {
            ShiftSalesDailyAggregate::query()->tap($only)->delete();

            ShiftSalesDailyAggregate::query()->insertUsing(
                self::COLUMNS,
                Sale::query()
                    ->tap(new WhereCounted)
                    ->tap($only)
                    ->toBase()
                    ->select(['creator_id', 'shift_date', 'shift'])
                    ->selectRaw('SUM(gross_cents), ?, ?', [$now, $now])
                    ->groupBy('creator_id', 'shift_date', 'shift'),
            );
        });
    }
}
