<?php

namespace App\Domains\Creator\Data;

final readonly class AccountData
{
    public function __construct(
        public string $id,
        public string $name,
        public bool $isAuthenticated,
    ) {}
}
