<?php


declare(strict_types=1);

namespace App\Domain\EnergyManagement\Repository;

use App\Domain\EnergyManagement\Entity\Person;
use App\Domain\EnergyManagement\ValueObject\PersonId;

interface PersonRepository
{
    public function save(Person $person): void;

    public function findById(PersonId $id): ?Person;

    public function findAll(): array;


}
