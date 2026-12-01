<?php

namespace Database\Factories;

use App\Domains\Creator\Models\Creator;
use Illuminate\Database\Eloquent\Factories\Factory;

class CreatorFactory extends Factory
{
    protected $model = Creator::class;

    public function definition(): array
    {
        return [
            'external_id' => 'acct_'.fake()->unique()->regexify('[a-z0-9]{16}'),
            'name' => fake()->firstName(),
            'is_connected' => true,
        ];
    }

    public function synced(?\DateTimeInterface $until = null): static
    {
        return $this->state(fn (): array => ['synced_until' => $until ?? now()]);
    }

    public function disconnected(): static
    {
        return $this->state(fn (): array => ['is_connected' => false]);
    }
}
