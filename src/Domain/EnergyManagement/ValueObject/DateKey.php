<?php

declare(strict_types=1);

namespace App\Domain\EnergyManagement\ValueObject;

use DateTimeImmutable;
use InvalidArgumentException;

final class DateKey
{
    private string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function fromDate(DateTimeImmutable $date): self
    {
        $value = $date->format('Y-m-d');

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            throw new InvalidArgumentException('Invalid date format for DateKey');
        }

        return new self($value);
    }

    public function toString(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->toString();
    }
}
