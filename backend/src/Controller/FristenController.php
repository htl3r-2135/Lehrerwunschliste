<?php

namespace App\Controller;

use App\Entity\Frist;
use App\Entity\Schuljahr;
use App\Repository\FristRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/fristen')]
class FristenController extends AbstractController
{
    private const ROLLEN = [
        'admin',
        'lehrer',
        'fachverantwortliche',
        'av_direktion',
    ];

    public function __construct(
        private readonly FristRepository $fristRepository,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    #[Route('', methods: ['GET'])]
    #[Route('/', methods: ['GET'])]
    public function getFristen(): JsonResponse
    {
        $schuljahr = $this->getAktivesSchuljahr();
        if (!$schuljahr) {
            return $this->json(['message' => 'Kein aktives Schuljahr gefunden'], 404);
        }

        $fristen = array_map(
            fn (Frist $frist): array => $this->serializeFrist($frist),
            $this->fristRepository->findBySchuljahr($schuljahr),
        );

        return $this->json($fristen);
    }

    #[Route('', methods: ['PUT'])]
    #[Route('/', methods: ['PUT'])]
    public function updateFristen(Request $request): JsonResponse
    {
        $schuljahr = $this->getAktivesSchuljahr();
        if (!$schuljahr) {
            return $this->json(['message' => 'Kein aktives Schuljahr gefunden'], 404);
        }

        $payload = json_decode($request->getContent(), true);
        if (!is_array($payload)) {
            return $this->json(['message' => 'Ungueltige JSON-Daten'], 400);
        }

        // Frontend payload: [{rolle: "...", datum: "YYYY-MM-DD"}]
        $entries = array_is_list($payload) ? $payload : [
            ['rolle' => 'admin', 'datum' => $payload['admin'] ?? null],
            ['rolle' => 'lehrer', 'datum' => $payload['lehrer'] ?? null],
            ['rolle' => 'fachverantwortliche', 'datum' => $payload['fachverantwortliche'] ?? null],
            ['rolle' => 'av_direktion', 'datum' => $payload['av_direktion'] ?? $payload['AV'] ?? null],
        ];

        foreach ($entries as $entry) {
            if (!is_array($entry) || !isset($entry['rolle']) || !is_string($entry['rolle'])) {
                return $this->json(['message' => 'Ungueltige Frist-Daten'], 400);
            }

            $typ = $entry['rolle'];
            if (!in_array($typ, self::ROLLEN, true)) {
                return $this->json(['message' => "Unbekannte Frist-Rolle: {$typ}"], 400);
            }

            $datumValue = $entry['datum'] ?? null;
            $existing = $this->fristRepository->findOneBySchuljahrAndTyp($schuljahr, $typ);

            if ($datumValue === null || $datumValue === '') {
                if ($existing) {
                    $this->fristRepository->remove($existing, false);
                }
                continue;
            }

            $datum = $this->parseDatum($datumValue);
            if (!$datum) {
                return $this->json(['message' => "Ungueltiges Datum fuer {$typ}"], 400);
            }

            $frist = $existing ?? new Frist();
            $frist
                ->setSchuljahr($schuljahr)
                ->setTyp($typ)
                ->setDatum($datum);
            $this->fristRepository->save($frist, false);
        }

        $this->entityManager->flush();

        $fristen = array_map(
            fn (Frist $frist): array => $this->serializeFrist($frist),
            $this->fristRepository->findBySchuljahr($schuljahr),
        );

        return $this->json($fristen);
    }

    private function getAktivesSchuljahr(): ?Schuljahr
    {
        return $this->entityManager
            ->getRepository(Schuljahr::class)
            ->findOneBy(['istAktiv' => true]);
    }

    private function parseDatum(mixed $datumValue): ?\DateTimeImmutable
    {
        if (!is_string($datumValue)) {
            return null;
        }

        $datum = \DateTimeImmutable::createFromFormat('!Y-m-d', $datumValue);
        $fehler = \DateTimeImmutable::getLastErrors();
        if (!$datum || ($fehler !== false && ($fehler['warning_count'] > 0 || $fehler['error_count'] > 0))) {
            return null;
        }

        return $datum;
    }

    private function serializeFrist(Frist $frist): array
    {
        return [
            'id' => $frist->getId(),
            'rolle' => $frist->getTyp(),
            'datum' => $frist->getDatum()?->format('Y-m-d'),
            'schuljahr_id' => $frist->getSchuljahr()?->getId(),
        ];
    }
}