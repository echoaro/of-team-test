<?php

namespace App\Domains\FansApi\Exceptions;

use App\Exceptions\ProviderException;
use Illuminate\Support\Str;
use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Request;
use Throwable;

final class FansApiException extends ProviderException
{
    public function __construct(
        string $message,
        bool $retryable,
        public readonly ?int $status = null,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $retryable, $previous);
    }

    public static function notConfigured(): self
    {
        return new self('FANSAPI_KEY is not set. Add your Fans API key to .env.', retryable: false);
    }

    public static function connectionFailed(Request $request, Throwable $previous): self
    {
        return new self(
            "Could not reach Fans API ({$request->resolveEndpoint()}): {$previous->getMessage()}",
            retryable: true,
            previous: $previous,
        );
    }

    public static function requestFailed(RequestException $exception, bool $retryable): self
    {
        $response = $exception->getResponse();
        $body = json_decode($response->body(), true);
        $error = is_array($body) ? ($body['error'] ?? null) : null;
        $detail = is_string($error) && $error !== '' ? $error : Str::limit(trim($response->body()), 200);

        return new self(
            "Fans API request to {$response->getRequest()->resolveEndpoint()} failed with HTTP {$response->status()}: {$detail}",
            $retryable,
            $response->status(),
            $exception,
        );
    }

    public static function unexpectedPayload(string $endpoint, string $reason): self
    {
        return new self("Unexpected Fans API {$endpoint} response: {$reason}", retryable: false);
    }
}
