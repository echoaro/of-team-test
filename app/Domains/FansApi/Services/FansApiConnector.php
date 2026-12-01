<?php

namespace App\Domains\FansApi\Services;

use App\Domains\FansApi\Exceptions\FansApiException;
use Saloon\Contracts\Authenticator;
use Saloon\Exceptions\Request\FatalRequestException;
use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Auth\TokenAuthenticator;
use Saloon\Http\Connector;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Plugins\AcceptsJson;
use Saloon\Traits\Plugins\AlwaysThrowOnErrors;
use Saloon\Traits\Plugins\HasTimeout;

final class FansApiConnector extends Connector
{
    use AcceptsJson, AlwaysThrowOnErrors, HasTimeout;

    public ?bool $useExponentialBackoff = true;

    protected int $connectTimeout;

    protected int $requestTimeout;

    public function __construct()
    {
        $this->tries = config()->integer('fansapi.retry.attempts');
        $this->retryInterval = config()->integer('fansapi.retry.base_delay_ms');
        $this->connectTimeout = config()->integer('fansapi.connect_timeout');
        $this->requestTimeout = config()->integer('fansapi.timeout');
    }

    public function resolveBaseUrl(): string
    {
        return config()->string('fansapi.base_url');
    }

    public function isConfigured(): bool
    {
        return filled(config('fansapi.key'));
    }

    public function json(Request $request, ?string $key = null): mixed
    {
        $json = json_decode($this->send($request)->body(), true);

        if (! is_array($json)) {
            throw FansApiException::unexpectedPayload($request->resolveEndpoint(), 'the body is not JSON');
        }

        return data_get($json, $key);
    }

    public function send(Request $request, ?MockClient $mockClient = null, ?callable $handleRetry = null): Response
    {
        if (! $this->isConfigured()) {
            throw FansApiException::notConfigured();
        }

        try {
            return parent::send($request, $mockClient, $handleRetry);
        } catch (FatalRequestException $exception) {
            throw FansApiException::connectionFailed($request, $exception);
        } catch (RequestException $exception) {
            throw FansApiException::requestFailed($exception, $this->isRetryable($exception->getStatus()));
        }
    }

    public function handleRetry(FatalRequestException|RequestException $exception, Request $request): bool
    {
        return $exception instanceof FatalRequestException || $this->isRetryable($exception->getStatus());
    }

    protected function defaultAuth(): Authenticator
    {
        return new TokenAuthenticator(config()->string('fansapi.key'));
    }

    private function isRetryable(int $status): bool
    {
        return in_array($status, [408, 425, 429], true) || $status >= 500;
    }
}
