<?php

declare(strict_types=1);

namespace App\Domain\EnergyManagement\Exception;

use DomainException;

final class InvalidTaskIdException extends DomainException
{
    public static function invalidFormat(string $given): self
    {
        return new self(
            sprintf(
                'Invalid TaskId format: "%s". Expected a valid UUID.',
                $given
            )
        );
    }
}
