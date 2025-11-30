<?php

declare(strict_types=1);

namespace App\Domain\EnergyManagement\Exception;

use DomainException;

final class InvalidEnergyProfileException extends DomainException
{
    public static function invalidType(string $given, array $validTypes): self
    {
        return new self(
            sprintf(
                'Invalid energy profile type "%s". Valid types are: %s',
                $given,
                implode(', ', $validTypes)
            )
        );
    }
}
