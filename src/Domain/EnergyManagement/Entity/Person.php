<?php

declare(strict_types=1);

namespace App\Domain\EnergyManagement\Entity;

use App\Domain\EnergyManagement\ValueObject\PersonId;
use App\Domain\EnergyManagement\ValueObject\EnergyPoints;
use App\Domain\EnergyManagement\ValueObject\EnergyProfileType;
use App\Domain\EnergyManagement\ValueObject\TaskId;
use App\Domain\EnergyManagement\ValueObject\TimeSlot;
use App\Domain\EnergyManagement\ValueObject\DateKey;
use DateTimeImmutable;

final class Person
{
    private PersonId $id;
    private string $name;
    private EnergyPoints $maxEnergy;
    private EnergyProfileType $energyProfileType;

    /** @var array<string, DailyEnergyBudget> */
    private array $dailyBudgets = [];

    private function __construct(
        PersonId $id,
        string $name,
        EnergyPoints $maxEnergy,
        EnergyProfileType $energyProfileType
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->maxEnergy = $maxEnergy;
        $this->energyProfileType = $energyProfileType;
    }

    public static function create(string $name, EnergyProfileType $energyProfileType): self
    {
        return new self(
            PersonId::generate(),
            $name,
            EnergyPoints::max(),
            $energyProfileType
        );
    }


    public function getId(): PersonId
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getMaxEnergy(): EnergyPoints
    {
        return $this->maxEnergy;
    }

    public function getEnergyProfile(): EnergyProfileType
    {
        return $this->energyProfileType;
    }

    public function getBudgetForDate(DateTimeImmutable $date): DailyEnergyBudget
    {
        $dateKey = DateKey::fromDate($date)->toString();

        if (!isset($this->dailyBudgets[$dateKey])) {
            $this->dailyBudgets[$dateKey] = new DailyEnergyBudget(
                $date,
                $this->maxEnergy
            );
        }

        return $this->dailyBudgets[$dateKey];
    }

    public function scheduleTask(Task $task, TimeSlot $timeSlot, DateTimeImmutable $date): void
    {
        $budget = $this->getBudgetForDate($date);
        $budget->scheduleTask($task, $timeSlot, $this->energyProfileType);
    }

    public function usePowerUp(PowerUp $powerUp, DateTimeImmutable $date): EnergyPoints
    {
        $budget = $this->getBudgetForDate($date);
        return $budget->applyPowerUp($powerUp);
    }

    public function completeTask(TaskId $taskId, DateTimeImmutable $date): void
    {
        $budget = $this->getBudgetForDate($date);
        $budget->completeTask($taskId);
    }

}
