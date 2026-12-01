<?php

namespace App\Domains\Sale\Exceptions;

use App\Exceptions\ProviderException;

final class StalledSyncException extends ProviderException
{
    public static function markerDidNotAdvance(string $account): self
    {
        return new self(
            "The pagination marker did not advance while syncing {$account}.",
            retryable: false,
        );
    }
}
