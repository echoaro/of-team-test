<?php

namespace App\Domains\Creator\Contracts;

interface AccountProvider
{
    public function isConfigured(): bool;

    public function accounts(): array;
}
