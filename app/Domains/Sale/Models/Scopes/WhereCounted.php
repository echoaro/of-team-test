<?php

namespace App\Domains\Sale\Models\Scopes;

use App\Domains\Sale\Enums\SaleStatus;
use Illuminate\Database\Eloquent\Builder;

final readonly class WhereCounted
{
    public function __invoke(Builder $query): void
    {
        $query->where('status', '!=', SaleStatus::Reversed->value);
    }
}
