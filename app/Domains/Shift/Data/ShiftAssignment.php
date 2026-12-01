<?php

namespace App\Domains\Shift\Data;

final readonly class ShiftAssignment
{
    public function __construct(
        public Shift $shift,
        public string $date,
    ) {}
}
