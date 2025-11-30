<?php


declare(strict_types=1);

namespace App\Domain\EnergyManagement\Repository;

use App\Domain\EnergyManagement\Entity\Task;
use App\Domain\EnergyManagement\ValueObject\TaskId;

interface TaskRepository
{
    public function findById(TaskId $id): ?Task;
    public function save(Task $task): void;
}
