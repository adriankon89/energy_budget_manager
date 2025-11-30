<?php

declare(strict_types=1);

namespace App\Domain\EnergyManagement\ValueObject;

use App\Domain\EnergyManagement\Exception\InvalidPersonIdException;
use Ramsey\Uuid\Uuid;

final class PersonId
{
    private readonly string $value;

    private function __construct(string $value)
    {
        if (!Uuid::isValid($value)) {
            throw InvalidPersonIdException::invalidFormat($value);
        }

        $this->value = $value;
    }

    public static function generate(): self
    {
        return new self(Uuid::uuid4()->toString());
    }

    public static function fromString(string $value): self
    {
        return new self($value);
    }

    public function toString(): string
    {
        return $this->value;
    }

    public function equals(PersonId $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
