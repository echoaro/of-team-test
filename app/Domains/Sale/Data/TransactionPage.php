<?php

namespace App\Domains\Sale\Data;

final readonly class TransactionPage
{
    public function __construct(
        public array $transactions,
        public ?string $nextMarker,
    ) {}

    public function hasMore(): bool
    {
        return $this->nextMarker !== null;
    }
}
