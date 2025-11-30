<?php

declare(strict_types=1);

namespace App\Domain\EnergyManagement\Entity;

use App\Domain\EnergyManagement\ValueObject\EnergyPoints;
use App\Domain\EnergyManagement\ValueObject\EnergyProfileType;
use App\Domain\EnergyManagement\ValueObject\TaskId;
use App\Domain\EnergyManagement\ValueObject\TimeSlot;
use App\Domain\EnergyManagement\ValueObject\PowerUpId;
use DateTimeImmutable;
use DomainException;

final class DailyEnergyBudget
{
    private DateTimeImmutable $date;
    private EnergyPoints $totalCapacity;
    private EnergyPoints $remainingEnergy;

    /** @var array<Task> */
    private array $tasks = [];

    private int $energyDebt = 0;

    /** @var array<string, int> powerUpId => uses today */
    private array $powerUpUses = [];

    public function __construct(
        DateTimeImmutable $date,
        EnergyPoints $totalCapacity
    ) {
        $this->date = $date;
        $this->totalCapacity = $totalCapacity;
        $this->remainingEnergy = $totalCapacity;
    }

    //TODO SPRWAwdzic jak to działało w poprzedniej wersji czy ten time slot potrzebuję tutaj? miałem chyba addTask i schedule task ?

    public function getEnergyDebt(): int
    {
        return $this->energyDebt;
    }

    public function getTotalCapacity(): EnergyPoints
    {
        return $this->totalCapacity;
    }

    public function getDate(): DateTimeImmutable
    {
        return $this->date;
    }

    public function scheduleTask(
        Task $task,
        TimeSlot $timeSlot,
        EnergyProfileType $energyProfile
    ): void {
        if ($this->findTaskById($task->getId()) !== null) {
            throw new DomainException('Task already exists in this daily budget');
        }

        if ($task->isCompleted()) {
            throw new DomainException('Cannot schedule completed task');
        }

        $availableEnergy = $this->calculateAvailableEnergyForTimeSlot(
            $timeSlot,
            $energyProfile
        );

        if ($availableEnergy->isLessThan($task->getEnergyCost())) {
            throw new DomainException(
                sprintf(
                    'Insufficient energy at %sh. Available: %d points, Required: %d points',
                    $timeSlot->value(),
                    $availableEnergy->toInt(),
                    $task->getEnergyCost()->toInt()
                )
            );
        }

        $task->scheduleAt($timeSlot);
        $this->tasks[] = $task;
        $this->remainingEnergy = $this->remainingEnergy->subtract($task->getEnergyCost());
    }

    private function calculateAvailableEnergyForTimeSlot(
        TimeSlot $timeSlot,
        EnergyProfileType $energyProfile
    ): EnergyPoints {
        $hour = $timeSlot->value();
        $multiplier = $energyProfile->getRestorationMultiplier($hour);

        $adjustedEnergy = (int) round($this->remainingEnergy->toInt() * $multiplier);

        return EnergyPoints::fromInt(min($adjustedEnergy, 100));
    }

    public function completeTask(TaskId $taskId): void
    {
        $task = $this->findTaskById($taskId);

        if ($task === null) {
            throw new DomainException('Task not found in budget');
        }

        if ($task->isCompleted()) {
            throw new DomainException('Task is already completed');
        }

        if (!$task->isScheduled()) {
            $this->energyDebt += $task->getEnergyCost()->toInt();
        }

        $task->complete();
    }

    public function getTasks(): array
    {
        return $this->tasks;
    }

    public function getScheduledTasks(): array
    {
        return array_filter($this->tasks, fn (Task $task) => $task->isScheduled());
    }

    public function getUnscheduledTasks(): array
    {
        return array_filter($this->tasks, fn (Task $task) => !$task->isScheduled());
    }

    public function getRemainingEnergy(): EnergyPoints
    {
        return $this->remainingEnergy;
    }

    public function applyPowerUp(PowerUp $powerUp): EnergyPoints
    {
        $powerUpId = $powerUp->getId()->toString();
        $uses = $this->powerUpUses[$powerUpId] ?? 0;

        if ($uses >= $powerUp->getMaxUsesPerDay()) {
            throw new DomainException('Power-up usage limit reached for today');
        }

        $base = $powerUp->getBaseRestore()->toInt();
        $decay = $powerUp->getDecayFactor();

        $restored = (int) round($base * pow($decay, $uses));

        if ($restored <= 0) {
            throw new DomainException('Power-up would restore no energy');
        }

        $newRemaining = min($this->totalCapacity->toInt(), $this->remainingEnergy->toInt() + $restored);
        $this->remainingEnergy = EnergyPoints::fromInt($newRemaining);

        $this->powerUpUses[$powerUpId] = $uses + 1;

        return EnergyPoints::fromInt($restored);
    }

    public function getPowerUpUses(): array
    {
        return $this->powerUpUses;
    }

    private function findTaskById(TaskId $taskId): ?Task
    {
        foreach ($this->tasks as $task) {
            if ($task->getId()->equals($taskId)) {
                return $task;
            }
        }

        return null;
    }
}
