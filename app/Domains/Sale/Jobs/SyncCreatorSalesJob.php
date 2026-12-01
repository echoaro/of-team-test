<?php

namespace App\Domains\Sale\Jobs;

use App\Domains\Creator\Models\Creator;
use App\Domains\Sale\Actions\SyncCreatorSales;
use App\Exceptions\ProviderException;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\WithoutOverlapping;

final class SyncCreatorSalesJob implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public int $tries = 4;

    public int $timeout = 240;

    public int $uniqueFor = 900;

    public function __construct(
        public readonly int $creatorId,
    ) {}

    public function uniqueId(): int
    {
        return $this->creatorId;
    }

    public function middleware(): array
    {
        return [
            (new WithoutOverlapping("creator:{$this->creatorId}"))->dontRelease()->expireAfter(600),
        ];
    }

    public function backoff(): array
    {
        return [30, 120, 300];
    }

    public function handle(SyncCreatorSales $syncCreatorSales): void
    {
        $creator = Creator::find($this->creatorId);

        if ($creator === null || ! $creator->is_connected) {
            return;
        }

        try {
            $syncCreatorSales($creator);
        } catch (ProviderException $exception) {

            if (! $exception->retryable) {
                $this->fail($exception);

                return;
            }

            throw $exception;
        }
    }
}
