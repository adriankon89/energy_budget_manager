<?php

declare(strict_types=1);

namespace App\Domain\EnergyManagement\Exception;

use DomainException;

final class InvalidTimeSlotHourException extends DomainException
{
    public static function outOfRange(int $given): self
    {
        {
            return new self(
                sprintf(
                    'Time slot hour must be between %d and %d, %d given.',
                    0,
                    23,
                    $given
                )
            );
        }
    }
}
