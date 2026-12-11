<?php

namespace App\Controller;

use App\Entity\Lehrer;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/teacher')]
class TeacherController extends AbstractController
{
    #[Route('/', methods: ['POST'])]
    public function createTeacher(Request $request,EntityManagerInterface $entityManager): JsonResponse 
    {
        $data = json_decode($request->getContent(), true);

        if (!is_array($data)) {
            return $this->json([
                'message' => 'Ungültige JSON-Daten'
            ], 400);
        }

        if (
            empty($data['kuerzel']) ||
            empty($data['name']) ||
            !isset($data['wochenstunden']) ||
            !isset($data['user_id'])
        ) {
            return $this->json([
                'message' => 'Kürzel, Name, Wochenstunden und User-ID sind erforderlich.'
            ], 400);
        }

        $user = $entityManager->getRepository(User::class)
            ->find($data['user_id']);

        if (!$user) {
            return $this->json([
                'message' => 'Der angegebene Benutzer wurde nicht gefunden.'
            ], 404);
        }

        try {
            $lehrer = new Lehrer();

            $lehrer->setUser($user);
            $lehrer->setKuerzel($data['kuerzel']);
            $lehrer->setName($data['name']);
            $lehrer->setWochenstunden((int) $data['wochenstunden']);

            $lehrer->setKarenzVon(
                !empty($data['karenz_von']) ? new \DateTimeImmutable($data['karenz_von']) : null
            );

            $lehrer->setKarenzBis(
                !empty($data['karenz_bis']) ? new \DateTimeImmutable($data['karenz_bis']) : null
            );

            $lehrer->setTeilzeitHinweis(
                $data['teilzeit_hinweis'] ?? null
            );

            $entityManager->persist($lehrer);
            $entityManager->flush();

            return $this->json([
                'teacher' => [
                    'id' => $lehrer->getId(),
                    'user_id' => $user->getId(),
                    'kuerzel' => $lehrer->getKuerzel(),
                    'name' => $lehrer->getName(),
                    'wochenstunden' => $lehrer->getWochenstunden(),
                    'karenz_von' => $lehrer->getKarenzVon()?->format('Y-m-d'),
                    'karenz_bis' => $lehrer->getKarenzBis()?->format('Y-m-d'),
                    'teilzeit_hinweis' => $lehrer->getTeilzeitHinweis(),
                ],
                'message' => 'Lehrer wurde erstellt',
            ], 201);

        } catch (\Throwable $e) {
            return $this->json([
                'message' => 'Fehler beim Erstellen des Lehrers.',
                'detail' => $e->getMessage(),
            ], 500);
        }
    }
}
