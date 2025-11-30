<?php

declare(strict_types=1);

namespace App\Presentation\Controller;

use App\Application\Service\ScheduleTaskForPersonService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

final class ScheduleTaskController extends AbstractController
{
    #[Route('/schedule-task', name: 'schedule_task', methods: ['GET','POST'])]
    public function schedule(Request $request, ScheduleTaskForPersonService $service): JsonResponse
    {
        $personId = (string) $request->query->get('personId', $request->request->get('personId', ''));
        $taskId = (string) $request->query->get('taskId', $request->request->get('taskId', ''));
        $dateStr = (string) $request->query->get('date', $request->request->get('date', date('Y-m-d')));
        $hour = (int) $request->query->get('hour', $request->request->get('hour', 12));

        if ($personId === '' || $taskId === '') {
            return new JsonResponse(['success' => false, 'error' => 'personId and taskId are required'], 400);
        }

        try {
            $date = new \DateTimeImmutable($dateStr);
        } catch (\Throwable $e) {
            return new JsonResponse(['success' => false, 'error' => 'Invalid date format, expected Y-m-d'], 400);
        }

        try {
            $service->execute($personId, $taskId, $date, $hour);
            return new JsonResponse(['success' => true]);
        } catch (\Throwable $e) {
            return new JsonResponse(['success' => false, 'error' => $e->getMessage()], 400);
        }
    }
}
