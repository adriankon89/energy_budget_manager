<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Domain\EnergyManagement\Entity\Person;
use App\Domain\EnergyManagement\Repository\PersonRepository;
use App\Domain\EnergyManagement\ValueObject\EnergyProfileType;

final class CreatePersonService
{
    private PersonRepository $personRepository;

    public function __construct(PersonRepository $personRepository)
    {
        $this->personRepository = $personRepository;
    }

    public function execute(string $name, string $energyProfileType): string
    {
        $profileType = EnergyProfileType::fromString($energyProfileType);

        $person = Person::create($name, $profileType);

        $this->personRepository->save($person);

        return $person->getId()->toString();
    }
}
