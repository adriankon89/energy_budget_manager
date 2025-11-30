<?php

declare(strict_types=1);

namespace App\Domain\EnergyManagement\Exception;

use App\Domain\EnergyManagement\ValueObject\PersonId;
use App\Domain\EnergyManagement\ValueObject\EnergyPoints;
use DomainException;

final class InsufficientEnergyException extends DomainException
{
    public static function forPerson(
        PersonId $personId,
        EnergyPoints $available,
        EnergyPoints $required
    ): self {
        return new self(
            sprintf(
                'Person %s has insufficient energy. Available: %d, Required: %d',
                $personId->toString(),
                $available->toInt(),
                $required->toInt()
            )
        );
    }
}
