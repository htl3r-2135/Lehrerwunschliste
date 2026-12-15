<?php

namespace App\Repository;

use App\Entity\Klasse;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Klasse>
 */
class KlasseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Klasse::class);
    }

    public function speichern(Klasse $klasse): void
    {
        $this->getEntityManager()->persist($klasse);
        $this->getEntityManager()->flush();
    }
}
