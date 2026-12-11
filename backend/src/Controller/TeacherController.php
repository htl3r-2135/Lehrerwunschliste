<?php

namespace App\Controller;

use App\Entity\Teacher;
use App\Repository\TeacherRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/teacher')]
class TeacherController extends AbstractController
{
    #[Route('/', methods: ['POST'])]
    public function createTeacher(
        Request $request,
        TeacherRepository $teacherRepository
    ): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!is_array($data)) {
            return $this->json([
                'message' => 'Ungültige JSON-Daten'
            ], 400);
        }

        $teacher = new Teacher();

        $teacher->setKuerzel($data['kuerzel'] ?? null);
        $teacher->setName($data['name'] ?? null);
        $teacher->setWochenstunden($data['wochenstunden'] ?? null);

        $teacher->setKarenzVon(
            !empty($data['karenz_von'])
                ? new \DateTime($data['karenz_von'])
                : null
        );

        $teacher->setKarenzBis(
            !empty($data['karenz_bis'])
                ? new \DateTime($data['karenz_bis'])
                : null
        );

        $teacher->setTeilzeitHinweis($data['teilzeit_hinweis'] ?? null);

        $teacherRepository->save($teacher, true);

        return $this->json([
            'teacher' => [
                'kuerzel' => $teacher->getKuerzel(),
                'name' => $teacher->getName(),
                'wochenstunden' => $teacher->getWochenstunden(),
                'karenz_von' => $teacher->getKarenzVon()?->format('Y-m-d'),
                'karenz_bis' => $teacher->getKarenzBis()?->format('Y-m-d'),
                'teilzeit_hinweis' => $teacher->getTeilzeitHinweis(),
            ],
            'message' => 'Lehrer wurde erstellt',
        ], 201);
    }
}