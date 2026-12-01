<?php

namespace App\Domains\Shift\Data;

use Carbon\CarbonImmutable;
use InvalidArgumentException;

final readonly class Shift
{
    public const int MINUTES_PER_DAY = 1440;

    public function __construct(
        public int $id,
        public string $name,
        public int $startMinute,
        public int $endMinute,
    ) {}

    public static function fromConfig(mixed $config): self
    {
        if (
            ! is_array($config)
            || ! is_int($config['id'] ?? null)
            || ! is_string($config['name'] ?? null)
            || ! is_string($config['start'] ?? null)
            || ! is_string($config['end'] ?? null)
        ) {
            throw new InvalidArgumentException('Invalid Shift config data');
        }

        return new self(
            $config['id'],
            $config['name'],
            self::parseTime($config['start']),
            self::parseTime($config['end']),
        );
    }

    public function crossesMidnight(): bool
    {
        return $this->endMinute <= $this->startMinute;
    }

    public function contains(int $minuteOfDay): bool
    {
        if ($this->crossesMidnight()) {
            return $minuteOfDay >= $this->startMinute || $minuteOfDay < $this->endMinute;
        }

        return $minuteOfDay >= $this->startMinute && $minuteOfDay < $this->endMinute;
    }

    public function hours(): string
    {
        return self::formatTime($this->startMinute). ' – ' .self::formatTime($this->endMinute);
    }

    private static function parseTime(string $time): int
    {
        $parsed = CarbonImmutable::createFromFormat('G:i', $time);

        return $parsed->hour * 60 + $parsed->minute;
    }

    private static function formatTime(int $minuteOfDay): string
    {
        $time = CarbonImmutable::createFromTime(intdiv($minuteOfDay, 60), $minuteOfDay % 60);
        $format = $time->minute === 0 ? 'ga' : 'g:ia';
        return $time->format($format);
    }
}
