<?php

declare(strict_types=1);

namespace App\Domain\EnergyManagement\ValueObject;

use App\Domain\EnergyManagement\Exception\InvalidTimeSlotHourException;

final class TimeSlot
{
    private int $hour;

    public function __construct(int $hour)
    {
        if ($hour < 0  || $hour > 23) {
          throw InvalidTimeSlotHourException::outOfRange($hour);
        }
        $this->hour = $hour;
    }

    public static function fromHour(int $hour): self
    {
        return new self($hour);
    }

    public function value(): int
    {
        return $this->hour;
    }

    public function isMorning(): bool
    {
        return $this->hour >= 6 && $this->hour < 12;
    }

    public function isAfterNoon(): bool
    {
        return $this->hour >= 12 && $this->hour < 18;
    }

    public function isEvening(): bool
    {
        return $this->hour >= 18 && $this->hour < 24;
    }

    public function isNight(): bool
    {
        return $this->hour >= 0 && $this->hour < 6;
    }
}
