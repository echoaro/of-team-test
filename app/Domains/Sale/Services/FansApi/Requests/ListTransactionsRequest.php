<?php

namespace App\Domains\Sale\Services\FansApi\Requests;

use Carbon\CarbonImmutable;
use DateTimeInterface;
use Saloon\Enums\Method;
use Saloon\Http\Request;

final class ListTransactionsRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        private readonly string $account,
        private readonly DateTimeInterface $since,
        private readonly ?string $marker = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/{$this->account}/transactions";
    }

    protected function defaultQuery(): array
    {
        $query = [
            'startDate' => CarbonImmutable::instance($this->since)->utc()->format('Y-m-d H:i:s'),
            'limit' => config()->integer('fansapi.page_size'),
        ];

        if ($this->marker !== null) {
            $query['marker'] = $this->marker;
        }

        return $query;
    }
}
