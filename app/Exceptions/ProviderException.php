<?php

namespace App\Exceptions;

use RuntimeException;
use Throwable;

abstract class ProviderException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly bool $retryable,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, 0, $previous);
    }
}
