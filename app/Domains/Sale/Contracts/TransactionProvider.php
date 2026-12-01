<?php

namespace App\Domains\Sale\Contracts;

use App\Domains\Sale\Data\TransactionPage;
use DateTimeInterface;

interface TransactionProvider
{
    public function transactions(string $account, DateTimeInterface $since, ?string $marker = null): TransactionPage;
}
