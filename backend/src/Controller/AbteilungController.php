<?php

namespace App\Controller;

use App\Entity\Abteilung;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/abteilung')]
final class AbteilungController extends AbstractController
{
    #[Route('/', name: 'app_abteilung_index', methods: ['GET'])]
    public function index(EntityManagerInterface $entityManager): JsonResponse
    {
        $abteilungen = $entityManager
            ->getRepository(Abteilung::class)
            ->findAll();

        return $this->json(array_map(
            fn (Abteilung $abteilung): array => $this->serializeAbteilung($abteilung),
            $abteilungen,
        ));
    }

    #[Route('/', name: 'app_abteilung_new', methods: ['POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $payload = json_decode($request->getContent(), true);
        if (!is_array($payload)) {
            return $this->json(['message' => 'Ungueltige JSON-Daten'], 400);
        }

        $name = $payload['name'] ?? null;
        $validationError = $this->validateName($name);
        if ($validationError !== null) {
            return $this->json(['message' => $validationError], 400);
        }

        $abteilung = new Abteilung();
        $abteilung->setName(trim($name));
        $entityManager->persist($abteilung);
        $entityManager->flush();

        return $this->json($this->serializeAbteilung($abteilung), 201);
    }

    #[Route('/{id}', name: 'app_abteilung_edit', methods: ['PUT'])]
    public function edit(Request $request, Abteilung $abteilung, EntityManagerInterface $entityManager): JsonResponse
    {
        $payload = json_decode($request->getContent(), true);
        if (!is_array($payload)) {
            return $this->json(['message' => 'Ungueltige JSON-Daten'], 400);
        }

        $name = $payload['name'] ?? null;
        $validationError = $this->validateName($name);
        if ($validationError !== null) {
            return $this->json(['message' => $validationError], 400);
        }

        $abteilung->setName(trim($name));
        $entityManager->flush();

        return $this->json($this->serializeAbteilung($abteilung));
    }

    #[Route('/{id}', name: 'app_abteilung_delete', methods: ['DELETE'])]
    public function delete(Abteilung $abteilung, EntityManagerInterface $entityManager): JsonResponse
    {
        $entityManager->remove($abteilung);
        $entityManager->flush();

        return $this->json(['message' => 'Abteilung geloescht']);
    }

    private function validateName(mixed $name): ?string
    {
        if (!is_string($name) || trim($name) === '') {
            return 'Der Name der Abteilung darf nicht leer sein';
        }

        if (mb_strlen(trim($name)) > 100) {
            return 'Der Name der Abteilung darf maximal 100 Zeichen lang sein';
        }

        return null;
    }

    private function serializeAbteilung(Abteilung $abteilung): array
    {
        return [
            'id' => $abteilung->getId(),
            'name' => $abteilung->getName(),
            'klassen' => $abteilung->getKlassen()->count(),
        ];
    }
}
