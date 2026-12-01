<?php

namespace App\Domains\ShiftReport\Listeners;

use App\Domains\Sale\Events\SalesChanged;
use App\Domains\ShiftReport\Actions\RefreshShiftSalesAggregates;

final class RefreshAggregatesWhenSalesChange
{
    public function __construct(
        private readonly RefreshShiftSalesAggregates $refreshShiftSalesAggregates,
    ) {}

    public function handle(SalesChanged $event): void
    {
        ($this->refreshShiftSalesAggregates)($event->creatorId, $event->shiftDates);
    }
}
