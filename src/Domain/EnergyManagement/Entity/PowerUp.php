<?php

declare(strict_types=1);

namespace App\Domain\EnergyManagement\Entity;

use App\Domain\EnergyManagement\ValueObject\PowerUpId;
use App\Domain\EnergyManagement\ValueObject\EnergyPoints;

final class PowerUp
{
    private PowerUpId $id;
    private string $name;
    private EnergyPoints $baseRestore;
    private float $decayFactor;
    private int $maxUsesPerDay;

    private function __construct(PowerUpId $id, string $name, EnergyPoints $baseRestore, float $decayFactor, int $maxUsesPerDay)
    {
        $this->id = $id;
        $this->name = $name;
        $this->baseRestore = $baseRestore;
        $this->decayFactor = $decayFactor;
        $this->maxUsesPerDay = $maxUsesPerDay;
    }

    public static function create(string $name, EnergyPoints $baseRestore, float $decayFactor = 0.5, int $maxUsesPerDay = 2): self
    {
        return new self(PowerUpId::generate(), $name, $baseRestore, $decayFactor, $maxUsesPerDay);
    }

    public function getId(): PowerUpId
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getBaseRestore(): EnergyPoints
    {
        return $this->baseRestore;
    }

    public function getDecayFactor(): float
    {
        return $this->decayFactor;
    }

    public function getMaxUsesPerDay(): int
    {
        return $this->maxUsesPerDay;
    }
}
