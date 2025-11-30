<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\InMemory;

use App\Domain\EnergyManagement\Entity\PowerUp;
use App\Domain\EnergyManagement\Repository\PowerUpRepository;
use App\Domain\EnergyManagement\ValueObject\PowerUpId;

final class InMemoryPowerUpRepository implements PowerUpRepository
{
    /** @var array<string, PowerUp> */
    private array $powerUps = [];

    public function save(PowerUp $powerUp): void
    {
        $this->powerUps[$powerUp->getId()->toString()] = $powerUp;
    }

    public function findById(PowerUpId $id): ?PowerUp
    {
        return $this->powerUps[$id->toString()] ?? null;
    }

    public function findAll(): array
    {
        return array_values($this->powerUps);
    }
}
