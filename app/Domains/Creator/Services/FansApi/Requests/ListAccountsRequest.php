<?php

namespace App\Domains\Creator\Services\FansApi\Requests;

use Saloon\Enums\Method;
use Saloon\Http\Request;

final class ListAccountsRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/accounts';
    }
}
