<?php

namespace App\Repository;

use App\Entity\Schuljahr;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<SchulJahr>
 */
class SchuljahrRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Schuljahr::class);
    }

    public function findActive(): Schuljahr
    {
        return $this->findOneBy(
            ['istAktiv' => true],
        );
    }

    public function save(Schuljahr $schuljahr, bool $flush = true): void
    {
        $this->getEntityManager()->persist($schuljahr);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
