<?php

namespace Database\Factories;

use App\Domains\Creator\Models\Creator;
use App\Domains\Sale\Enums\SaleStatus;
use App\Domains\Sale\Models\Sale;
use App\Domains\Shift\Data\ShiftSchedule;
use Carbon\CarbonImmutable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\Factory;

class SaleFactory extends Factory
{
    protected $model = Sale::class;

    public function definition(): array
    {
        return [
            'creator_id' => Creator::factory(),
            'external_id' => fake()->unique()->regexify('[a-f0-9]{24}'),
            'status' => SaleStatus::Completed,
            'gross_cents' => fake()->numberBetween(300, 20_000),
            ...self::timing(CarbonImmutable::instance(fake()->dateTimeBetween('-29 days'))),
        ];
    }

    public function soldAt(DateTimeInterface|string $moment): static
    {
        return $this->state(fn (): array => self::timing(CarbonImmutable::parse($moment)));
    }

    public function amount(int $cents): static
    {
        return $this->state(fn (): array => ['gross_cents' => $cents]);
    }

    public function reversed(): static
    {
        return $this->state(fn (): array => ['status' => SaleStatus::Reversed]);
    }

    private static function timing(CarbonImmutable $soldAt): array
    {
        $assignment = app(ShiftSchedule::class)->assign($soldAt);

        return [
            'sold_at' => $soldAt->utc(),
            'shift' => $assignment->shift->id,
            'shift_date' => $assignment->date,
        ];
    }
}
