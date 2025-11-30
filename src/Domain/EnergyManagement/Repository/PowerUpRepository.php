<?php

declare(strict_types=1);

namespace App\Domain\EnergyManagement\Repository;

use App\Domain\EnergyManagement\Entity\PowerUp;
use App\Domain\EnergyManagement\ValueObject\PowerUpId;

interface PowerUpRepository
{
    public function findById(PowerUpId $id): ?PowerUp;
    public function findAll(): array;
    public function save(PowerUp $powerUp): void;
}
