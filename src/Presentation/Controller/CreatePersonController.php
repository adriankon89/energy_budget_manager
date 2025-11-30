<?php

declare(strict_types=1);

namespace App\Presentation\Controller;

use App\Application\Service\CreatePersonService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

final class CreatePersonController extends AbstractController
{
    #[Route('/create-person', name: 'create_person', methods: ['GET'])]
    public function create(Request $request, CreatePersonService $createPersonService): JsonResponse
    {

        $name = (string) $request->query->get('name', 'Test User');

        $profile = (string) $request->query->get('profile', 'balanced');

        try {
            $id = $createPersonService->execute($name, $profile);

            return new JsonResponse(['success' => true, 'id' => $id]);
        } catch (\Throwable $e) {
            return new JsonResponse(['success' => false, 'error' => $e->getMessage()], 400);
        }
    }
}
