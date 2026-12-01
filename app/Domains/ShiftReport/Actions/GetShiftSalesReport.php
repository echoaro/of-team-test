<?php

namespace App\Domains\ShiftReport\Actions;

use App\Domains\Creator\Models\Creator;
use App\Domains\Sale\Models\Sale;
use App\Domains\Sale\Models\Scopes\WhereCounted;
use App\Domains\Shift\Data\Shift;
use App\Domains\Shift\Data\ShiftSchedule;
use App\Domains\ShiftReport\Models\ShiftSalesDailyAggregate;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

final class GetShiftSalesReport
{
    public function __construct(
        private readonly ShiftSchedule $schedule,
    ) {}

    public function __invoke(Collection $creators): array
    {
        $days = config()->integer('sales.report_days');
        $now = CarbonImmutable::now();
        $since = $now->subDays($days);

        $byCreator = $this->totals($since);
        $byShift = $this->sumAcross($byCreator);

        return [
            'period' => [
                'from' => $since->setTimezone($this->schedule->timezone)->toDateString(),
                'to' => $now->setTimezone($this->schedule->timezone)->toDateString(),
                'days' => $days,
            ],
            'timezone' => $now->setTimezone($this->schedule->timezone)->format('T'),
            'shifts' => array_map(fn (Shift $shift): array => [
                'id' => $shift->id,
                'name' => $shift->name,
                'hours' => $shift->hours(),
                'amount' => $byShift[$shift->id] ?? 0,
            ], $this->schedule->shifts),
            'bestShiftId' => $this->bestShiftId($byShift),
            'total' => array_sum($byShift),
            'creators' => $this->creators($creators, $byCreator),
        ];
    }

    private function totals(CarbonImmutable $since): array
    {
        $firstDate = $this->schedule->assign($since)->date;

        $wholeDays = ShiftSalesDailyAggregate::query()
            ->where('shift_date', '>', $firstDate)
            ->toBase()
            ->select(['creator_id', 'shift'])
            ->selectRaw('SUM(gross_cents) AS amount')
            ->groupBy('creator_id', 'shift');

        $firstDay = Sale::query()
            ->tap(new WhereCounted)
            ->where('shift_date', $firstDate)
            ->where('sold_at', '>=', $since)
            ->toBase()
            ->select(['creator_id', 'shift'])
            ->selectRaw('SUM(gross_cents) AS amount')
            ->groupBy('creator_id', 'shift');

        $totals = [];

        foreach ($wholeDays->unionAll($firstDay)->get() as $row) {
            $totals[$row->creator_id][$row->shift] = ($totals[$row->creator_id][$row->shift] ?? 0) + $row->amount;
        }

        return $totals;
    }

    private function sumAcross(array $byCreator): array
    {
        $sum = [];

        foreach ($byCreator as $byShift) {
            foreach ($byShift as $shiftId => $amount) {
                $sum[$shiftId] = ($sum[$shiftId] ?? 0) + $amount;
            }
        }

        return $sum;
    }

    private function bestShiftId(array $byShift): ?int
    {
        $bestId = null;
        $bestAmount = 0;

        foreach ($this->schedule->shifts as $shift) {
            $amount = $byShift[$shift->id] ?? 0;

            if ($amount > $bestAmount) {
                $bestId = $shift->id;
                $bestAmount = $amount;
            }
        }

        return $bestId;
    }

    private function creators(Collection $creators, array $byCreator): array
    {
        $rows = $creators
            ->filter(fn (Creator $creator): bool => $creator->is_connected || isset($byCreator[$creator->id]))
            ->map(function (Creator $creator) use ($byCreator): array {
                $byShift = $byCreator[$creator->id] ?? [];

                return [
                    'id' => $creator->id,
                    'name' => $creator->name,
                    'shifts' => array_map(fn (Shift $shift): array => [
                        'shiftId' => $shift->id,
                        'amount' => $byShift[$shift->id] ?? 0,
                    ], $this->schedule->shifts),
                    'total' => array_sum($byShift),
                ];
            })
            ->sortByDesc(fn (array $row): int => $row['total'])
            ->all();

        return array_values($rows);
    }
}
