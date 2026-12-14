<?php

namespace App\Repository;

use App\Entity\Fach;
use App\Entity\FachSchulstufe;
use App\Entity\Klasse;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Fach>
 */
class FachRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Fach::class);
    }

    /** Gibt es schon ein Fach mit diesem Namen? Groß-/Kleinschreibung zählt nicht. */
    public function existiertName(string $name): bool
    {
        return $this->createQueryBuilder('f')
            ->select('COUNT(f.id)')
            ->andWhere('LOWER(f.name) = LOWER(:name)')
            ->setParameter('name', $name)
            ->getQuery()
            ->getSingleScalarResult() > 0;
    }

    /**
     * Speichert das Fach samt Schulstufen.
     * FachSchulstufe hat (fach_id, schulstufe) als Schlüssel, deshalb braucht das Fach
     * zuerst seine ID → zwei Flushes in einer Transaktion.
     *
     * @param list<int> $schulstufen
     */
    public function speichern(Fach $fach, array $schulstufen): void
    {
        $em = $this->getEntityManager();
        $em->wrapInTransaction(function () use ($em, $fach, $schulstufen): void {
            $em->persist($fach);
            $em->flush();

            foreach ($schulstufen as $stufe) {
                $em->persist(new FachSchulstufe($fach, $stufe));
            }
            $em->flush();
        });
    }

    /**
     * Fächer, die in dieser Klasse unterrichtet werden:
     * Abteilung UND Schulstufe der Klasse müssen zum Fach passen.
     *
     * @return list<array{id: int, name: string, wochenstunden: int}>
     */
    public function findFuerKlasse(Klasse $klasse): array
    {
        return $this->createQueryBuilder('f')
            ->select('f.id', 'f.name', 'f.wochenstunden')
            ->innerJoin('f.abteilungen', 'a')
            ->innerJoin('f.schulstufen', 's')
            ->andWhere('a = :abteilung')
            ->andWhere('s.schulstufe = :schulstufe')
            ->setParameter('abteilung', $klasse->getAbteilung())
            ->setParameter('schulstufe', $klasse->getSchulstufe())
            ->orderBy('f.name', 'ASC')
            ->getQuery()
            ->getArrayResult();
    }
}
