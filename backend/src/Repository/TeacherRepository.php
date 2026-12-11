<?php

namespace App\Repository;

use App\Entity\Teacher;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class TeacherRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Teacher::class);
    }

    public function findAllTeachers(): array
    {
        return $this->findAll();
    }

    public function findByKuerzel(string $kuerzel): ?Teacher
    {
        return $this->findOneBy([
            'kuerzel' => $kuerzel
        ]);
    }

    public function findByName(string $name): array
    {
        return $this->findBy([
            'name' => $name
        ]);
    }

    public function save(Teacher $teacher, bool $flush = false): void
    {
        $this->getEntityManager()->persist($teacher);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Teacher $teacher, bool $flush = false): void
    {
        $this->getEntityManager()->remove($teacher);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}