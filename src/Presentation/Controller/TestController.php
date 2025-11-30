<?php

declare(strict_types=1);

namespace App\Presentation\Controller;

use App\Application\Service\CreatePersonService;
use App\Application\Service\CreateTaskService;
use App\Application\Service\ScheduleTaskForPersonService;
use App\Domain\EnergyManagement\Repository\PersonRepository;
use App\Domain\EnergyManagement\ValueObject\PersonId;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

final class TestController extends AbstractController
{
    #[Route('/test', name: 'test', methods: ['GET'])]
    public function create(
        Request $request,
        CreatePersonService $createPersonService,
        CreateTaskService $createTaskService,
        ScheduleTaskForPersonService $scheduleService,
        PersonRepository $personRepository
    ): JsonResponse {
        // Create person
        $name = 'Test User '.bin2hex(random_bytes(4));
        $profile = 'balanced';
        $personId = $createPersonService->execute($name, $profile);

        // Create tasks using service
        $taskName1 = 'Write report';
        $energyCost1 = 10;
        $taskId1 = $createTaskService->execute($taskName1, $energyCost1);

        $taskName2 = 'Meeting';
        $energyCost2 = 15;
        $taskId2 = $createTaskService->execute($taskName2, $energyCost2);


        $date = new \DateTimeImmutable();
        try {
            $scheduleService->execute($personId, $taskId1, $date, 9);
            $scheduleService->execute($personId, $taskId2, $date, 14);
        } catch (\Throwable $e) {
            return new JsonResponse(['success' => false, 'error' => $e->getMessage()], 400);
        }

        $personIdVo = PersonId::fromString($personId);

        $person = $personRepository->findById($personIdVo);

        return new JsonResponse([
            'success' => true,
            'personId' => $personId,
            'leftBudget' => $person->getBudgetForDate($date)->getRemainingEnergy()->toInt(),
            'tasks' => [
                ['id' => $taskId1, 'name' => $taskName1],
                ['id' => $taskId2, 'name' => $taskName2],
            ],
        ]);
    }
}
