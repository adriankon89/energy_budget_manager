<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\InMemory;

use App\Domain\EnergyManagement\Entity\Task;
use App\Domain\EnergyManagement\Repository\TaskRepository;
use App\Domain\EnergyManagement\ValueObject\TaskId;

final class InMemoryTaskRepository implements TaskRepository
{
    /** @var array<string, Task> */
    private array $tasks = [];

    public function save(Task $task): void
    {
        $this->tasks[$task->getId()->toString()] = $task;
    }

    public function findById(TaskId $id): ?Task
    {
        return $this->tasks[$id->toString()] ?? null;
    }

    public function findAll(): array
    {
        return array_values($this->tasks);
    }
}
