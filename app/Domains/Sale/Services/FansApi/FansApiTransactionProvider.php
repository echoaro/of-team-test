<?php

namespace App\Domains\Sale\Services\FansApi;

use App\Domains\FansApi\Exceptions\FansApiException;
use App\Domains\FansApi\Services\FansApiConnector;
use App\Domains\Sale\Contracts\TransactionProvider;
use App\Domains\Sale\Data\TransactionData;
use App\Domains\Sale\Data\TransactionPage;
use App\Domains\Sale\Enums\SaleStatus;
use App\Domains\Sale\Services\FansApi\Requests\ListTransactionsRequest;
use Carbon\CarbonImmutable;
use Carbon\Exceptions\InvalidFormatException;
use DateTimeInterface;

final class FansApiTransactionProvider implements TransactionProvider
{
    public function __construct(
        private readonly FansApiConnector $connector,
    ) {}

    public function transactions(string $account, DateTimeInterface $since, ?string $marker = null): TransactionPage
    {
        $data = $this->connector->json(new ListTransactionsRequest($account, $since, $marker), 'data');

        if (! is_array($data) || ! is_array($data['list'] ?? null)) {
            throw FansApiException::unexpectedPayload('transactions', 'missing data.list');
        }

        return new TransactionPage(
            array_values(array_map($this->toTransaction(...), $data['list'])),
            $this->nextMarker($data),
        );
    }

    private function nextMarker(array $data): ?string
    {
        if (! ($data['hasMore'] ?? false)) {
            return null;
        }

        $marker = $data['nextMarker'] ?? null;

        if ((! is_string($marker) && ! is_int($marker)) || $marker === '') {
            throw FansApiException::unexpectedPayload('transactions', 'hasMore is true but nextMarker is missing');
        }

        return (string) $marker;
    }

    private function toTransaction(mixed $row): TransactionData
    {
        $id = is_array($row) ? ($row['id'] ?? null) : null;
        $createdAt = is_array($row) ? ($row['createdAt'] ?? null) : null;

        if (! is_array($row) || ! is_string($id) || $id === '' || ! is_string($createdAt)) {
            throw FansApiException::unexpectedPayload('transactions', 'transaction without an id or createdAt');
        }

        try {
            $createdAt = CarbonImmutable::parse($createdAt)->setTimezone(config('app.timezone'));
        } catch (InvalidFormatException) {
            throw FansApiException::unexpectedPayload('transactions', "unreadable createdAt on transaction {$id}");
        }

        return new TransactionData(
            id: $id,
            createdAt: $createdAt,
            grossCents: $this->cents($row['amount'] ?? 0),
            status: SaleStatus::fromProvider(is_string($row['status'] ?? null) ? $row['status'] : null),
        );
    }

    private function cents(mixed $amount): int
    {
        return is_numeric($amount) ? (int) round($amount * 100) : 0;
    }
}
