<?php

namespace App\Domains\ShiftReport\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;

final readonly class WhereCreatorShiftDates
{
    public function __construct(
        private int $creatorId,
        private array $shiftDates,
    ) {}

    public function __invoke(Builder $query): void
    {
        $query
            ->where('creator_id', $this->creatorId)
            ->whereIn('shift_date', $this->shiftDates);
    }
}
