<?php

namespace App\Controller;

use App\Entity\Lehrer;
use App\Entity\User;
use App\Entity\Role;
use App\Repository\RoleRepository;
use App\Repository\TeacherRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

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
        ];
    }

    return $this->json($result);
}

    #[Route('/', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = $request->toArray();

        if (!filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL) || strlen($data['kuerzel'] ?? '') !== 3) {
            return $this->json(['message' => 'E-Mail oder Kürzel ungültig.'], 400);
        }

        #Rolle setzen manuell
        $role = new Role();
        $role->setBezeichnung('LEHRER');

        #User und Lehrer speichern
        $user = new User();
        $user->setEmail($data['email']);
        $user->setRole($role);

        $lehrer = new Lehrer();
        $lehrer->setKuerzel($data['kuerzel']);
        $lehrer->setName($data['name']);
        $lehrer->setWochenstunden((int) $data['wochenstunden']);

        $lehrer->setKarenzVon(
            !empty($data['karenz_von'])
                ? new \DateTimeImmutable($data['karenz_von'])
                : null
        );

        $lehrer->setKarenzBis(
            !empty($data['karenz_bis'])
                ? new \DateTimeImmutable($data['karenz_bis'])
                : null
        );

        $lehrer->setTeilzeitHinweis($data['teilzeit_hinweis'] ?? null);

        $user->setLehrer($lehrer);

        $em->persist($role);
        $em->persist($user);
        $em->persist($lehrer);

        $em->flush();

        return $this->json([
            'id' => $lehrer->getId(),
            'kuerzel' => $lehrer->getKuerzel(),
            'name' => $lehrer->getName(),
            'email' => $user->getEmail(),
            'wochenstunden' => $lehrer->getWochenstunden(),
            'karenz_von' => $lehrer->getKarenzVon()?->format('Y-m-d'),
            'karenz_bis' => $lehrer->getKarenzBis()?->format('Y-m-d'),
            'teilzeit_hinweis' => $lehrer->getTeilzeitHinweis(),
        ], 201);
    }
}