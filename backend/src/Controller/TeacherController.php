<?php

namespace App\Controller;

use App\Entity\Lehrer;
use App\Entity\User;
use App\Entity\Role;
use App\Repository\RoleRepository;
use App\Repository\TeacherRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Fach;

#[Route('/api/teacher')]
final class TeacherController extends AbstractController
{
    #[Route('/', methods: ['GET'])]
    public function index(EntityManagerInterface $em): JsonResponse
    {
        $result = [];

        foreach ($em->getRepository(Lehrer::class)->findAll() as $lehrer) {
            $result[] = [
                'id' => $lehrer->getId(),
                'kuerzel' => $lehrer->getKuerzel(),
                'name' => $lehrer->getName(),
                'email' => $lehrer->getUser()->getEmail(),
                'wochenstunden' => $lehrer->getWochenstunden(),
                'karenz_von' => $lehrer->getKarenzVon()?->format('Y-m-d'),
                'karenz_bis' => $lehrer->getKarenzBis()?->format('Y-m-d'),
                'teilzeit_hinweis' => $lehrer->getTeilzeitHinweis(),
                'faecher' => array_map(
                    fn (Fach $f) => ['id' => $f->getId(), 'name' => $f->getName()],
                    $lehrer->getVerantworteteFaecher()->getValues()
                ),
            ];
        }

        return $this->json($result);
    }

    #[Route('/', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        try {
            $data = $request->toArray();
        } catch (\Throwable) {
            return $this->json(['message' => 'Ungültige Anfrage.'], 400);
        }

        $kuerzel = trim((string) ($data['kuerzel'] ?? ''));
        $name = trim((string) ($data['name'] ?? ''));
        $email = trim((string) ($data['email'] ?? ''));

        if (mb_strlen($kuerzel) !== 3) {
            return $this->json(['message' => 'Das Kürzel muss genau 3 Zeichen lang sein.'], 400);
        }
        if ($name === '') {
            return $this->json(['message' => 'Bitte Vor- und Nachname angeben.'], 400);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->json(['message' => 'Die E-Mail-Adresse ist ungültig.'], 400);
        }

        $wochenstunden = filter_var(
            $data['wochenstunden'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 0, 'max_range' => 40]]
        );
        if ($wochenstunden === false) {
            return $this->json(['message' => 'Wochenstunden müssen eine ganze Zahl zwischen 0 und 40 sein.'], 400);
        }

        try {
            $karenzVon = !empty($data['karenz_von']) ? new \DateTimeImmutable($data['karenz_von']) : null;
            $karenzBis = !empty($data['karenz_bis']) ? new \DateTimeImmutable($data['karenz_bis']) : null;
        } catch (\Exception) {
            return $this->json(['message' => 'Ungültiges Datum bei der Karenz.'], 400);
        }
        if ($karenzVon && $karenzBis && $karenzBis < $karenzVon) {
            return $this->json(['message' => 'Das Karenz-Ende darf nicht vor dem Karenz-Beginn liegen.'], 400);
        }

        if ($em->getRepository(Lehrer::class)->findOneBy(['kuerzel' => $kuerzel])) {
            return $this->json(['message' => "Das Kürzel $kuerzel ist bereits vergeben."], 409);
        }
        if ($em->getRepository(User::class)->findOneBy(['email' => $email])) {
            return $this->json(['message' => 'Diese E-Mail-Adresse ist bereits registriert.'], 409);
        }

        $role = $em->getRepository(Role::class)->findOneBy(['bezeichnung' => 'LEHRER']);
        if (!$role) {
            $role = new Role();
            $role->setBezeichnung('LEHRER');
            $em->persist($role);
        }

        $user = new User();
        $user->setEmail($email);
        $user->setRole($role);

        $lehrer = new Lehrer();
        $lehrer->setKuerzel($kuerzel);
        $lehrer->setName($name);
        $lehrer->setWochenstunden($wochenstunden);
        $lehrer->setKarenzVon($karenzVon);
        $lehrer->setKarenzBis($karenzBis);
        $lehrer->setTeilzeitHinweis($data['teilzeit_hinweis'] ?? null);

        $user->setLehrer($lehrer);

        $fachIds = array_filter((array) ($data['faecher'] ?? []), 'is_int');
        foreach ($em->getRepository(Fach::class)->findBy(['id' => $fachIds]) as $fach) {
            $fach->addVerantwortlicher($lehrer);
        }

        $em->persist($user);
        $em->persist($lehrer);

        try {
            $em->flush();
        } catch (UniqueConstraintViolationException) {
            return $this->json(['message' => 'Kürzel oder E-Mail existiert bereits.'], 409);
        }

        return $this->json([
            'id' => $lehrer->getId(),
            'kuerzel' => $lehrer->getKuerzel(),
            'name' => $lehrer->getName(),
            'email' => $user->getEmail(),
            'wochenstunden' => $lehrer->getWochenstunden(),
            'karenz_von' => $lehrer->getKarenzVon()?->format('Y-m-d'),
            'karenz_bis' => $lehrer->getKarenzBis()?->format('Y-m-d'),
            'teilzeit_hinweis' => $lehrer->getTeilzeitHinweis(),
            'faecher' => array_map(
                fn (Fach $f) => ['id' => $f->getId(), 'name' => $f->getName()],
                $lehrer->getVerantworteteFaecher()->getValues(),
            ),
        ], 201);
    }

    #[Route('/{id}', requirements: ['id' => '\d+'], methods: ['PUT'])]
    public function update(int $id, Request $request, EntityManagerInterface $em): JsonResponse
    {
        $lehrer = $em->find(Lehrer::class, $id);

        if (!$lehrer) {
            return $this->json(['message' => 'Diesen Lehrer gibt es nicht.'], 404);
        }

        try {
            $data = $request->toArray();
        } catch (\Throwable) {
            return $this->json(['message' => 'Ungültige Anfrage.'], 400);
        }

        $kuerzel = trim((string) ($data['kuerzel'] ?? ''));
        $name = trim((string) ($data['name'] ?? ''));
        $email = trim((string) ($data['email'] ?? ''));

        if (mb_strlen($kuerzel) !== 3) {
            return $this->json(['message' => 'Das Kürzel muss genau 3 Zeichen lang sein.'], 400);
        }

        if ($name === '') {
            return $this->json(['message' => 'Bitte Vor- und Nachname angeben.'], 400);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->json(['message' => 'Die E-Mail-Adresse ist ungültig.'], 400);
        }

        $stunden = filter_var(
            $data['wochenstunden'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 0, 'max_range' => 40]]
        );

        if ($stunden === false) {
            return $this->json(['message' => 'Wochenstunden müssen zwischen 0 und 40 liegen.'], 400);
        }

        try {
            $karenzVon = !empty($data['karenz_von'])
                ? new \DateTimeImmutable($data['karenz_von'])
                : null;

            $karenzBis = !empty($data['karenz_bis'])
                ? new \DateTimeImmutable($data['karenz_bis'])
                : null;
        } catch (\Exception) {
            return $this->json(['message' => 'Ungültiges Karenz-Datum.'], 400);
        }

        if ($karenzVon && $karenzBis && $karenzBis < $karenzVon) {
            return $this->json(['message' => 'Das Karenz-Ende darf nicht vor dem Beginn liegen.'], 400);
        }

        $andererLehrer = $em->getRepository(Lehrer::class)->findOneBy([
            'kuerzel' => $kuerzel
        ]);

        if ($andererLehrer && $andererLehrer->getId() !== $id) {
            return $this->json(['message' => 'Dieses Kürzel ist bereits vergeben.'], 409);
        }

        $user = $lehrer->getUser();

        $andererUser = $em->getRepository(User::class)->findOneBy([
            'email' => $email
        ]);

        if ($andererUser && $andererUser !== $user) {
            return $this->json(['message' => 'Diese E-Mail-Adresse ist bereits registriert.'], 409);
        }

        $lehrer->setKuerzel($kuerzel);
        $lehrer->setName($name);
        $lehrer->setWochenstunden($stunden);
        $lehrer->setKarenzVon($karenzVon);
        $lehrer->setKarenzBis($karenzBis);
        $lehrer->setTeilzeitHinweis($data['teilzeit_hinweis'] ?? null);

        $user->setEmail($email);

        foreach ($lehrer->getVerantworteteFaecher()->toArray() as $fach) {
            $fach->removeVerantwortlicher($lehrer);
        }

        $fachIds = array_filter((array) ($data['faecher'] ?? []), 'is_int');

        $faecher = $em->getRepository(Fach::class)->findBy([
            'id' => $fachIds
        ]);

        foreach ($faecher as $fach) {
            $fach->addVerantwortlicher($lehrer);
        }

        try {
            $em->flush();
        } catch (UniqueConstraintViolationException) {
            return $this->json(['message' => 'Kürzel oder E-Mail existiert bereits.'], 409);
        }

        return $this->json([
            'id' => $lehrer->getId(),
            'kuerzel' => $lehrer->getKuerzel(),
            'name' => $lehrer->getName(),
            'email' => $user->getEmail(),
            'wochenstunden' => $lehrer->getWochenstunden(),
            'karenz_von' => $lehrer->getKarenzVon()?->format('Y-m-d'),
            'karenz_bis' => $lehrer->getKarenzBis()?->format('Y-m-d'),
            'teilzeit_hinweis' => $lehrer->getTeilzeitHinweis(),
            'faecher' => array_map(
                fn (Fach $f) => ['id' => $f->getId(), 'name' => $f->getName()],
                $lehrer->getVerantworteteFaecher()->getValues()
            ),
        ]);
    }

    #[Route('/{id}', requirements: ['id' => '\d+'], methods: ['DELETE'])]
    public function loeschen(int $id, EntityManagerInterface $em): JsonResponse
    {
        $lehrer = $em->find(Lehrer::class, $id);
        if (null === $lehrer) {
            return $this->json(['fehler' => ['Diesen Lehrer gibt es nicht mehr.']], 404);
        }

        $user = $lehrer->getUser();

        if (!$lehrer->getWuensche()->isEmpty()
            || !$lehrer->getZuteilungen()->isEmpty()
            || !$user->getVergebeneZuteilungen()->isEmpty()
        ) {
            return $this->json([
                'fehler' => ['Der Lehrer hat noch Wünsche oder Zuteilungen und kann nicht gelöscht werden.'],
            ], 409);
        }

        foreach ($lehrer->getVerantworteteFaecher()->toArray() as $fach) {
            $fach->removeVerantwortlicher($lehrer);
        }
        foreach ($user->getOtpTokens()->toArray() as $token) {
            $em->remove($token);
        }

        $em->remove($lehrer);
        $em->remove($user);
        $em->flush();

        return new JsonResponse(null, 204);
    }

}