<?php

namespace App\Repository;

use App\Entity\Frist;
use App\Entity\Schuljahr;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Frist>
 */
class FristRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Frist::class);
    }

    public function findBySchuljahr(Schuljahr $schuljahr): array
    {
        return $this->findBy(
            ['schuljahr' => $schuljahr],
            ['typ' => 'ASC'],
        );
    }

    public function findOneBySchuljahrAndTyp(Schuljahr $schuljahr, string $typ): ?Frist
    {
        return $this->findOneBy([
            'schuljahr' => $schuljahr,
            'typ' => $typ,
        ]);
    }

    public function save(Frist $frist, bool $flush = true): void
    {
        $this->getEntityManager()->persist($frist);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Frist $frist, bool $flush = true): void
    {
        $this->getEntityManager()->remove($frist);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
