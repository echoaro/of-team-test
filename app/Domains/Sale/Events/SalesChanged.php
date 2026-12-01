<?php

namespace App\Domains\Sale\Events;

use Illuminate\Foundation\Events\Dispatchable;

final class SalesChanged
{
    use Dispatchable;

    public function __construct(
        public readonly int $creatorId,
        public readonly array $shiftDates,
    ) {}
}
