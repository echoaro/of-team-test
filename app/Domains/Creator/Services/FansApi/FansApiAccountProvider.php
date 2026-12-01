<?php

namespace App\Domains\Creator\Services\FansApi;

use App\Domains\Creator\Contracts\AccountProvider;
use App\Domains\Creator\Data\AccountData;
use App\Domains\Creator\Services\FansApi\Requests\ListAccountsRequest;
use App\Domains\FansApi\Exceptions\FansApiException;
use App\Domains\FansApi\Services\FansApiConnector;

final class FansApiAccountProvider implements AccountProvider
{
    public function __construct(
        private readonly FansApiConnector $connector,
    ) {}

    public function isConfigured(): bool
    {
        return $this->connector->isConfigured();
    }

    public function accounts(): array
    {
        $json = $this->connector->json(new ListAccountsRequest);
        $rows = is_array($json) && ! array_is_list($json) ? ($json['data'] ?? null) : $json;

        if (! is_array($rows)) {
            throw FansApiException::unexpectedPayload('accounts', 'expected a list of accounts');
        }

        return array_values(array_map($this->toAccount(...), $rows));
    }

    private function toAccount(mixed $row): AccountData
    {
        $id = is_array($row) ? ($row['id'] ?? null) : null;

        if (! is_array($row) || ! is_string($id) || $id === '') {
            throw FansApiException::unexpectedPayload('accounts', 'account without an id');
        }

        $profile = is_array($row['onlyfans_user_data'] ?? null) ? $row['onlyfans_user_data'] : [];

        return new AccountData(
            id: $id,
            name: $this->text($row['display_name'] ?? null)
                ?? $this->text($profile['name'] ?? null)
                ?? $this->text($row['onlyfans_username'] ?? null)
                ?? $id,
            isAuthenticated: ($row['is_authenticated'] ?? false) === true,
        );
    }

    private function text(mixed $value): ?string
    {
        return is_string($value) && trim($value) !== '' ? trim($value) : null;
    }
}
