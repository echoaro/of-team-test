<?php

namespace App\Domains\Sale\Data;

use App\Domains\Sale\Enums\SaleStatus;
use Carbon\CarbonImmutable;

final readonly class TransactionData
{
    public function __construct(
        public string $id,
        public CarbonImmutable $createdAt,
        public int $grossCents,
        public SaleStatus $status,
    ) {}
}
