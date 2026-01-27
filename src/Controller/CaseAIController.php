<?php

namespace App\Controller;

use App\Service\CaseAIService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class CaseAIController extends AbstractController
{
    #[Route('/api/case/analyze', name: 'case_analyze_ai', methods: ['POST'])]
    public function analyzeCase(Request $request, CaseAIService $aiService): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['description']) || empty(trim($data['description']))) {
            return new JsonResponse([
                'success' => false,
                'error' => 'La descripción del caso es obligatoria'
            ], 400);
        }

        try {
            $analysis = $aiService->analyzeCase($data['description']);

            return new JsonResponse([
                'success' => true,
                'analysis' => $analysis
            ]);

        } catch (\Exception $e) {
            return new JsonResponse([
                'success' => false,
                'error' => 'Error al analizar el caso: ' . $e->getMessage()
            ], 500);
        }
    }
}