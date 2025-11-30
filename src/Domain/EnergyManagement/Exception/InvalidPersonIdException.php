<?php

declare(strict_types=1);

namespace App\Domain\EnergyManagement\Exception;

use DomainException;

final class InvalidPersonIdException extends DomainException
{
    public static function invalidFormat(string $given): self
    {
        return new self(
            sprintf(
                'Invalid PersonId format: "%s". Expected a valid UUID.',
                $given
            )
        );
    }
}
