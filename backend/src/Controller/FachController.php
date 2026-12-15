<?php

namespace App\Controller;

use App\Entity\Abteilung;
use App\Entity\Fach;
use App\Entity\Klasse;
use App\Enum\FachArt;
use App\Repository\AbteilungRepository;
use App\Repository\FachRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/faecher')]
class FachController extends AbstractController
{
    public function __construct(
        private readonly FachRepository $fachRepository,
        private readonly AbteilungRepository $abteilungRepository,
    ) {
    }

    #[Route('', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $faecher = $this->fachRepository->findBy([], ['name' => 'ASC']);

        return $this->json(array_map(
            fn (Fach $fach) => [
                'id' => $fach->getId(),
                'name' => $fach->getName(),
            ],
            $faecher
        ));
    }

    #[Route('/abteilungen', methods: ['GET'])]
    public function abteilungen(): JsonResponse
    {
        return $this->json(array_map(
            fn (Abteilung $a) => ['id' => $a->getId(), 'name' => $a->getName()],
            $this->abteilungRepository->findBy([], ['name' => 'ASC']),
        ));
    }

    #[Route('/anzahl', methods: ['GET'])]
    public function anzahl(): JsonResponse
    {
        return $this->json(['anzahl' => $this->fachRepository->count()]);
    }

    #[Route('/klasse/{id}', methods: ['GET'])]
    public function fuerKlasse(Klasse $klasse): JsonResponse
    {
        return $this->json($this->fachRepository->findFuerKlasse($klasse));
    }

    #[Route('', methods: ['POST'])]
    public function erstellen(Request $request): JsonResponse
    {
        $daten = $request->toArray();

        $name = trim((string) ($daten['name'] ?? ''));
        $art = FachArt::tryFrom((string) ($daten['art'] ?? ''));
        $wochenstunden = filter_var($daten['wochenstunden'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 20]]);
        $gruppenteiler = in_array($daten['gruppenteiler'] ?? null, [null, ''], true)
            ? null
            : filter_var($daten['gruppenteiler'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 40]]);
        $abteilungen = $this->abteilungRepository->findBy(['id' => (array) ($daten['abteilungen'] ?? [])]);
        $schulstufen = array_values(array_unique(array_filter(
            (array) ($daten['schulstufen'] ?? []),
            fn ($stufe) => is_int($stufe) && $stufe >= 1 && $stufe <= 5,
        )));

        $fehler = [];
        if ('' === $name || mb_strlen($name) > 100) {
            $fehler[] = 'Bitte einen Fachnamen (max. 100 Zeichen) eingeben.';
        }
        if (null === $art) {
            $fehler[] = 'Bitte eine Art auswählen.';
        }
        if (false === $wochenstunden) {
            $fehler[] = 'Bitte gültige Wochenstunden (1–20) angeben.';
        }
        if (false === $gruppenteiler) {
            $fehler[] = 'Der Gruppenteiler muss zwischen 1 und 40 liegen.';
        }
        if ([] === $abteilungen) {
            $fehler[] = 'Bitte mindestens eine Abteilung auswählen.';
        }
        if ([] === $schulstufen) {
            $fehler[] = 'Bitte mindestens eine Schulstufe auswählen.';
        }
        if ([] !== $fehler) {
            return $this->json(['fehler' => $fehler], 422);
        }

        if ($this->fachRepository->existiertName($name)) {
            return $this->json(['fehler' => ['Das Fach „'.$name.'“ gibt es bereits.']], 409);
        }

        $fach = (new Fach())
            ->setName($name)
            ->setArt($art)
            ->setWochenstunden($wochenstunden)
            ->setGruppenteiler($gruppenteiler);
        foreach ($abteilungen as $abteilung) {
            $fach->addAbteilung($abteilung);
        }
        $this->fachRepository->speichern($fach, $schulstufen);

        return $this->json([
            'message' => 'Fach „'.$name.'“ wurde gespeichert.',
            'anzahl' => $this->fachRepository->count(),
        ], 201);
    }
}
