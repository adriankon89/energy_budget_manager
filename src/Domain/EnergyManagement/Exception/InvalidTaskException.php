<?php

declare(strict_types=1);

namespace App\Domain\EnergyManagement\Exception;

use DomainException;

final class InvalidTaskException extends DomainException
{
    public static function emptyName(): self
    {
        return new self('Task name cannot be empty');
    }

    public static function invalidEnergyCost(int $cost): self
    {
        return new self(
            sprintf(
                'Invalid energy cost: %d. Energy cost must be positive',
                $cost
            )
        );
    }
}
