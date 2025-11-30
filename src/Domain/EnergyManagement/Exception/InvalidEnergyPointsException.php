<?php

declare(strict_types=1);

namespace App\Domain\EnergyManagement\Exception;

use DomainException;

final class InvalidEnergyPointsException extends DomainException
{
    public static function outOfRange(int $given, int $min, int $max): self
    {
        return new self(
            sprintf(
                'Energy points must be between %d and %d, %d given.',
                $min,
                $max,
                $given
            )
        );
    }
}
