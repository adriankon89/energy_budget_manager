<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Domain\EnergyManagement\Entity\Task;
use App\Domain\EnergyManagement\Repository\TaskRepository;
use App\Domain\EnergyManagement\ValueObject\EnergyPoints;

final class CreateTaskService
{
    private TaskRepository $taskRepository;

    public function __construct(TaskRepository $taskRepository)
    {
        $this->taskRepository = $taskRepository;
    }

    public function execute(string $name, int $energyCost): string
    {
        $task = Task::create($name, EnergyPoints::fromInt($energyCost));

        $this->taskRepository->save($task);

        return $task->getId()->toString();
    }
}
