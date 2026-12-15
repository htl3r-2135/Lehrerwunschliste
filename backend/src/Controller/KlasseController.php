<?php

namespace App\Controller;

use App\Entity\Klasse;
use App\Repository\AbteilungRepository;
use App\Repository\KlasseRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/klassen')]
class KlasseController extends AbstractController
{
    public function __construct(
        private readonly KlasseRepository $klasseRepository,
        private readonly AbteilungRepository $abteilungRepository,
    ) {
    }

    #[Route('', methods: ['GET'])]
    public function liste(): JsonResponse
    {
        return $this->json(array_map(
            fn (Klasse $k) => [
                'id' => $k->getId(),
                'bezeichnung' => $k->getBezeichnung(),
                'abteilung' => $k->getAbteilung()->getName(),
                'schulstufe' => $k->getSchulstufe(),
                'schuelerAnzahl' => $k->getSchuelerAnzahl(),
            ],
            $this->klasseRepository->findBy([], ['bezeichnung' => 'ASC']),
        ));
    }

    #[Route('', methods: ['POST'])]
    public function erstellen(Request $request): JsonResponse
    {
        $daten = $request->toArray();

        $bezeichnung = trim((string) ($daten['bezeichnung'] ?? ''));
        $schulstufe = filter_var($daten['schulstufe'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
        $schuelerAnzahl = filter_var($daten['schuelerAnzahl'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 40]]);
        $abteilungId = filter_var($daten['abteilung'] ?? null, FILTER_VALIDATE_INT);
        $abteilung = false === $abteilungId ? null : $this->abteilungRepository->find($abteilungId);

        $fehler = [];
        if ('' === $bezeichnung || mb_strlen($bezeichnung) > 20) {
            $fehler[] = 'Bitte eine Klassenbezeichnung (max. 20 Zeichen) eingeben.';
        }
        if (false === $schulstufe) {
            $fehler[] = 'Bitte eine gültige Schulstufe (1–5) angeben.';
        }
        if (false === $schuelerAnzahl) {
            $fehler[] = 'Bitte eine gültige Schüleranzahl (1–40) angeben.';
        }
        if (null === $abteilung) {
            $fehler[] = 'Bitte eine Abteilung auswählen.';
        }
        if ([] !== $fehler) {
            return $this->json(['fehler' => $fehler], 422);
        }

        $klasse = (new Klasse())
            ->setBezeichnung($bezeichnung)
            ->setSchulstufe($schulstufe)
            ->setSchuelerAnzahl($schuelerAnzahl)
            ->setAbteilung($abteilung);
        $this->klasseRepository->speichern($klasse);

        return $this->json([
            'message' => 'Klasse „'.$bezeichnung.'“ wurde gespeichert.',
        ], 201);
    }
}
