<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\InMemory;

use App\Domain\EnergyManagement\Entity\Person;
use App\Domain\EnergyManagement\Repository\PersonRepository;
use App\Domain\EnergyManagement\ValueObject\PersonId;

final class InMemoryPersonRepository implements PersonRepository
{
    /** @var array<string, Person> */
    private array $persons = [];

    public function save(Person $person): void
    {
        $this->persons[$person->getId()->toString()] = $person;
    }

    public function findById(PersonId $id): ?Person
    {
        return $this->persons[$id->toString()] ?? null;
    }

    public function findAll(): array
    {
        return array_values($this->persons);
    }
}
