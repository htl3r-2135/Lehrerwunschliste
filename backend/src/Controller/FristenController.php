<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/fristen')]
class FristenController extends AbstractController {

    #[Route('/', methods: ['GET'])]
    public function getFristen(Request $request): JsonResponse
    {

        $fristen = [
            'admin' =>  null,
            'lehrer' =>  null,
            'fachverantwortliche' =>  null,
            'av_direktion' =>  null,
        ];

        return $this->json([
            'fristen' => $fristen,
            'message' => 'Fristen wurden geladen',
        ], 200);
    }

    #[Route('/create', methods: ['GET'])]
    public function createFristen(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $fristen = [
            'admin' => $data['admin'] ?? null,
            'lehrer' => $data['lehrer'] ?? null,
            'fachverantwortliche' => $data['fachverantwortliche'] ?? null,
            'av_direktion' => $data['AV'] ?? null,
        ];

        return $this->json([
            'fristen' => $fristen,
            'message' => 'Fristen wurde erstellt',
        ], 201);
    }
}