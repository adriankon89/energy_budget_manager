<?php

declare(strict_types=1);

namespace App\Presentation\Controller;

use App\Application\Service\CreatePersonService;
use App\Application\Service\CreateTaskService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

final class CreateTaskController extends AbstractController
{
    #[Route('/create-task', name: 'create_task', methods: ['GET'])]
    public function create(Request $request, CreateTaskService $createTaskService): JsonResponse
    {

        $name = (string) $request->query->get('name', 'Test Task');

        $energyCost = (int) $request->query->get('energy_cost', 0);

        try {
            $id = $createTaskService->execute($name, $energyCost);

            return new JsonResponse(['success' => true, 'id' => $id]);
        } catch (\Throwable $e) {
            return new JsonResponse(['success' => false, 'error' => $e->getMessage()], 400);
        }
    }
}
