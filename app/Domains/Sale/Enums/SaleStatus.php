<?php

namespace App\Domains\Sale\Enums;

enum SaleStatus: int
{
    case Pending = 0;
    case Completed = 1;
    case Reversed = 2;

    public static function fromProvider(?string $status): self
    {
        return match ($status) {
            'done' => self::Completed,
            'undo' => self::Reversed,
            default => self::Pending,
        };
    }
}
