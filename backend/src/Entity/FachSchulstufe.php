<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * FACH_SCHULSTUFE: zusammengesetzter Primärschlüssel (fach_id, schulstufe).
 * Keine reine N:M-Zwischentabelle, da "schulstufe" ein Wert und keine eigene Entität ist.
 * Die Schlüsselbestandteile sind unveränderlich und werden ausschließlich über den Konstruktor gesetzt.
 */
#[ORM\Entity]
#[ORM\Table(name: 'fach_schulstufe')]
class FachSchulstufe
{
    public const MIN_SCHULSTUFE = 1;
    public const MAX_SCHULSTUFE = 5;

    #[ORM\Id]
    #[ORM\ManyToOne(targetEntity: Fach::class, inversedBy: 'schulstufen')]
    #[ORM\JoinColumn(name: 'fach_id', referencedColumnName: 'fach_id', nullable: false)]
    private Fach $fach;

    #[ORM\Id]
    #[ORM\Column(name: 'schulstufe', type: Types::SMALLINT)]
    private int $schulstufe;

    public function __construct(Fach $fach, int $schulstufe)
    {
        if ($schulstufe < self::MIN_SCHULSTUFE || $schulstufe > self::MAX_SCHULSTUFE) {
            throw new \InvalidArgumentException(sprintf(
                'Schulstufe muss zwischen %d und %d liegen, %d angegeben.',
                self::MIN_SCHULSTUFE,
                self::MAX_SCHULSTUFE,
                $schulstufe,
            ));
        }

        $this->fach = $fach;
        $this->schulstufe = $schulstufe;
        $fach->addSchulstufe($this);
    }

    public function getFach(): Fach
    {
        return $this->fach;
    }

    public function getSchulstufe(): int
    {
        return $this->schulstufe;
    }
}
