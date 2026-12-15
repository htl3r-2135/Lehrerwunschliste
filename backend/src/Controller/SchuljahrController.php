<?php

namespace App\Controller;

use App\Entity\Schuljahr;
use App\Repository\SchuljahrRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/schuljahr')]
final class SchuljahrController extends AbstractController
{
    public function __construct(
        private readonly SchuljahrRepository $schuljahrRepository,
        private readonly EntityManagerInterface $entityManager,
    ) {}

    /**
     * GET /api/schuljahr/
     *
     * Returns the currently active school year.
     *
     * Success response: {"bezeichnung": "2026/2027", "aktiv": true}
     *
     * @return JsonResponse 200 with the active school year, or 404 if none is active
     */
    #[Route('/active', methods: ['GET'])]
    public function getActiveSJ(): JsonResponse
    {
        $schuljahr = $this->schuljahrRepository->findActive();
        if (!$schuljahr) {
            return $this->json(['message' => 'Kein aktives Schuljahr gefunden'], 404);
        }

        return $this->json($this->serializeSchuljahr($schuljahr));
    }

    /**
     * GET /api/schuljahr/
     *
     * Returns the currently active school year.
     *
     * Success response: {"bezeichnung": "2026/2027", "aktiv": true}
     *
     * @return JsonResponse 200 with the active school year, or 404 if none is active
     */
    #[Route('/', methods: ['GET'])]
    public function getAllSJ(): JsonResponse
    {
        $schuljahre = $this->schuljahrRepository->findAll();
        if (!$schuljahre) {
            return $this->json(['message' => 'Keine Schuljahre gefunden'], 404);
        }

        return $this->json(array_map(
            fn (Schuljahr $schuljahr) => $this->serializeSchuljahr($schuljahr),
            $schuljahre
       ));
    }

    /**
     * PUT /api/schuljahr/
     *
     * Creates the school year if it does not exist, then marks it as active.
     *
     * The request body must be a JSON string, for example: "2026/2027".
     *
     * Success response: {"bezeichnung": "2026/2027", "aktiv": true}
     *
     * @return JsonResponse 200 with the active school year, or 400 if the body is invalid JSON or is not a string
     */
    #[Route('/', methods: ['PUT'])]
    public function setActiveSJ(Request $request): JsonResponse
    {
        $payload = json_decode($request->getContent(), true);
        if (!is_string($payload)) {
            return $this->json(['message' => 'Ungueltige JSON-Daten'], 400);
        }

        $existing = $this->schuljahrRepository->findOneBy(['bezeichnung' => $payload]);

        $schuljahr = $existing ?? new Schuljahr();
        $schuljahr
            ->setBezeichnung($payload)
            ->setIstAktiv(true);
        $this->schuljahrRepository->save($schuljahr, false);

        $this->entityManager->flush();

        return $this->json($this->serializeSchuljahr($schuljahr));
    }

    private function serializeSchuljahr(Schuljahr $frist): array
    {
        return [
            'bezeichnung' => $frist->getBezeichnung(),
            'aktiv' => $frist->isIstAktiv(),
        ];
    }
}
