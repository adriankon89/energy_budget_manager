<?php

declare(strict_types=1);

namespace App\Domain\EnergyManagement\ValueObject;

use App\Domain\EnergyManagement\Exception\InvalidEnergyPointsException;

final class EnergyPoints
{
    private const MIN_POINTS = 0;
    private const MAX_POINTS = 100;

    private readonly int $points;

    private function __construct(int $points)
    {
        if ($points < self::MIN_POINTS || $points > self::MAX_POINTS) {
            throw InvalidEnergyPointsException::outOfRange($points, self::MIN_POINTS, self::MAX_POINTS);
        }

        $this->points = $points;
    }

    public static function fromInt(int $points): self
    {
        return new self($points);
    }

    public static function zero(): self
    {
        return new self(self::MIN_POINTS);
    }

    public static function max(): self
    {
        return new self(self::MAX_POINTS);
    }

    public function add(EnergyPoints $other): self
    {
        return new self($this->points + $other->points);
    }

    public function subtract(EnergyPoints $other): self
    {
        return new self($this->points - $other->points);
    }

    public function isGreaterThan(EnergyPoints $other): bool
    {
        return $this->points > $other->points;
    }

    public function isLessThan(EnergyPoints $other): bool
    {
        return $this->points < $other->points;
    }

    public function equals(EnergyPoints $other): bool
    {
        return $this->points === $other->points;
    }

    public function toInt(): int
    {
        return $this->points;
    }

    public function __toString(): string
    {
        return (string) $this->points;
    }
}
