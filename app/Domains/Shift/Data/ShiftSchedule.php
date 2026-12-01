<?php

namespace App\Domains\Shift\Data;

use Carbon\CarbonImmutable;
use DateTimeInterface;
use DateTimeZone;
use InvalidArgumentException;
use LogicException;

final readonly class ShiftSchedule
{
    public DateTimeZone $timezone;

    public array $shifts;

    public function __construct(string $timezone, array $shifts)
    {
        $this->timezone = new DateTimeZone($timezone);
        $this->shifts = $shifts;

        $this->assertShiftsCoverTheDayExactlyOnce();
    }

    public static function fromConfig(string $timezone, array $shifts): self
    {
        return new self(
            $timezone,
            array_values(array_map(Shift::fromConfig(...), $shifts)),
        );
    }

    public function assign(DateTimeInterface $moment): ShiftAssignment
    {
        $local = CarbonImmutable::instance($moment)->setTimezone($this->timezone);
        $minuteOfDay = $local->hour * 60 + $local->minute;

        foreach ($this->shifts as $shift) {
            if (! $shift->contains($minuteOfDay)) {
                continue;
            }

            $startedYesterday = $shift->crossesMidnight() && $minuteOfDay < $shift->endMinute;

            return new ShiftAssignment(
                $shift,
                ($startedYesterday ? $local->subDay() : $local)->toDateString(),
            );
        }

        throw new LogicException('No shift covers '.$local->toTimeString().'.');
    }

    private function assertShiftsCoverTheDayExactlyOnce(): void
    {
        if ($this->shifts === []) {
            throw new InvalidArgumentException('At least one shift must be configured.');
        }

        $ids = array_map(fn (Shift $shift): int => $shift->id, $this->shifts);

        if (count($ids) !== count(array_unique($ids))) {
            throw new InvalidArgumentException('Shift IDs must be unique.');
        }

        for ($minute = 0; $minute < Shift::MINUTES_PER_DAY; $minute++) {
            $covering = count(array_filter(
                $this->shifts,
                fn (Shift $shift): bool => $shift->contains($minute),
            ));

            if ($covering !== 1) {
                throw new InvalidArgumentException(sprintf(
                    'Shifts must cover the whole day without overlapping: %02d:%02d is covered by %d shifts.',
                    intdiv($minute, 60),
                    $minute % 60,
                    $covering,
                ));
            }
        }
    }
}
