<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Domain\EnergyManagement\Repository\PersonRepository;
use App\Domain\EnergyManagement\Repository\TaskRepository;
use App\Domain\EnergyManagement\ValueObject\PersonId;
use App\Domain\EnergyManagement\ValueObject\TaskId;
use App\Domain\EnergyManagement\ValueObject\TimeSlot;
use DateTimeImmutable;
use DomainException;

final class ScheduleTaskForPersonService
{
    private PersonRepository $personRepository;
    private TaskRepository $taskRepository;

    public function __construct(
        PersonRepository $personRepository,
        TaskRepository $taskRepository
    ) {
        $this->personRepository = $personRepository;
        $this->taskRepository = $taskRepository;
    }

    public function execute(
        string $personId,
        string $taskId,
        DateTimeImmutable $date,
        int $timeSlotHour
    ): void {

        $person = $this->personRepository->findById(PersonId::fromString($personId));

        if ($person === null) {
            throw new DomainException("Person with ID {$personId} not found");
        }

        $task = $this->taskRepository->findById(TaskId::fromString($taskId));

        if ($task === null) {
            throw new DomainException("Task with ID {$taskId} not found");
        }
        //TODO

        // 3. Execute business logic through aggregate root
        //$timeSlot = TimeSlot::fromHour($timeSlotHour); // ← FIX: use named constructor

        $timeSlot = new TimeSlot($timeSlotHour);
        $person->scheduleTask($task, $timeSlot, $date);

        $this->personRepository->save($person);
    }
}
