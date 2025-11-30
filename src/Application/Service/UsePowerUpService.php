<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Domain\EnergyManagement\Repository\PowerUpRepository;
use App\Domain\EnergyManagement\Repository\PersonRepository;
use App\Domain\EnergyManagement\ValueObject\PersonId;
use App\Domain\EnergyManagement\ValueObject\PowerUpId;
use DateTimeImmutable;
use DomainException;

final class UsePowerUpService
{
    private PersonRepository $personRepository;
    private PowerUpRepository $powerUpRepository;

    public function __construct(PersonRepository $personRepository, PowerUpRepository $powerUpRepository)
    {
        $this->personRepository = $personRepository;
        $this->powerUpRepository = $powerUpRepository;
    }

    public function execute(string $personId, string $powerUpId, DateTimeImmutable $date)
    {
        $person = $this->personRepository->findById(PersonId::fromString($personId));

        if ($person === null) {
            throw new DomainException("Person with ID {$personId} not found");
        }

        $powerUp = $this->powerUpRepository->findById(PowerUpId::fromString($powerUpId));

        if ($powerUp === null) {
            throw new DomainException("PowerUp with ID {$powerUpId} not found");
        }

        $restored = $person->usePowerUp($powerUp, $date);

        $this->personRepository->save($person);

        return $restored;
    }
}
