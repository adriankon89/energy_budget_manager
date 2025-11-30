<?php

declare(strict_types=1);

namespace App\Domain\EnergyManagement\Entity;

use App\Domain\EnergyManagement\ValueObject\EnergyPoints;
use App\Domain\EnergyManagement\ValueObject\TaskId;
use App\Domain\EnergyManagement\ValueObject\TimeSlot;
use App\Domain\EnergyManagement\Exception\InvalidTaskException;
use DateTimeImmutable;
use DomainException;

final class Task
{
    private TaskId $id;
    private string $name;
    private EnergyPoints $energyCost;
    private ?TimeSlot $scheduledTime;
    private bool $completed;
    private DateTimeImmutable $createdAt;

    private function __construct(
        TaskId $id,
        string $name,
        EnergyPoints $energyCost
    ) {
        if (empty(trim($name))) {
            throw InvalidTaskException::emptyName();
        }

        $this->id = $id;
        $this->name = $name;
        $this->energyCost = $energyCost;
        $this->scheduledTime = null;
        $this->completed = false;
        $this->createdAt = new DateTimeImmutable();
    }

    public static function create(string $name, EnergyPoints $energyCost): self
    {
        return new self(TaskId::generate(), $name, $energyCost);
    }

    public function scheduleAt(TimeSlot $timeSlot): void
    {
        if ($this->completed) {
            throw new DomainException('Cannot schedule a completed task');
        }

        $this->scheduledTime = $timeSlot;
    }

    public function reschedule(TimeSlot $newTimeSlot): void
    {
        if ($this->completed) {
            throw new DomainException('Cannot reschedule a completed task');
        }

        $this->scheduledTime = $newTimeSlot;
    }

    public function complete(): void
    {
        if ($this->completed) {
            throw new DomainException('Task is already completed');
        }

        $this->completed = true;
    }

    public function getId(): TaskId
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEnergyCost(): EnergyPoints
    {
        return $this->energyCost;
    }

    public function getScheduledTime(): ?TimeSlot
    {
        return $this->scheduledTime;
    }

    public function isCompleted(): bool
    {
        return $this->completed;
    }

    public function isScheduled(): bool
    {
        return $this->scheduledTime !== null;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }
}
