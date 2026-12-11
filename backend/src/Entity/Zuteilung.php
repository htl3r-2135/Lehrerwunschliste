<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'zuteilung')]
class Zuteilung
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'zuteilung_id', type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Schuljahr::class, inversedBy: 'zuteilungen')]
    #[ORM\JoinColumn(name: 'schuljahr_id', referencedColumnName: 'schuljahr_id', nullable: false)]
    private ?Schuljahr $schuljahr = null;

    #[ORM\ManyToOne(targetEntity: Klasse::class, inversedBy: 'zuteilungen')]
    #[ORM\JoinColumn(name: 'klasse_id', referencedColumnName: 'klasse_id', nullable: false)]
    private ?Klasse $klasse = null;

    #[ORM\ManyToOne(targetEntity: Fach::class, inversedBy: 'zuteilungen')]
    #[ORM\JoinColumn(name: 'fach_id', referencedColumnName: 'fach_id', nullable: false)]
    private ?Fach $fach = null;

    #[ORM\ManyToOne(targetEntity: Lehrer::class, inversedBy: 'zuteilungen')]
    #[ORM\JoinColumn(name: 'lehrer_id', referencedColumnName: 'lehrer_id', nullable: false)]
    private ?Lehrer $lehrer = null;

    /**
     * Optionaler Bezug zum ursprünglichen Wunsch (ER: 0..1).
     * Wird der Wunsch gelöscht, bleibt die Zuteilung bestehen (ON DELETE SET NULL).
     */
    #[ORM\ManyToOne(targetEntity: Wunsch::class, inversedBy: 'zuteilungen')]
    #[ORM\JoinColumn(name: 'wunsch_id', referencedColumnName: 'wunsch_id', nullable: true, onDelete: 'SET NULL')]
    private ?Wunsch $wunsch = null;

    #[ORM\Column(name: 'stunden', type: Types::SMALLINT)]
    private ?int $stunden = null;

    /** User, der die Zuteilung vorgenommen hat */
    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'vergebeneZuteilungen')]
    #[ORM\JoinColumn(name: 'zugeteilt_von', referencedColumnName: 'user_id', nullable: false)]
    private ?User $zugeteiltVon = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSchuljahr(): ?Schuljahr
    {
        return $this->schuljahr;
    }

    public function setSchuljahr(?Schuljahr $schuljahr): static
    {
        $this->schuljahr = $schuljahr;

        return $this;
    }

    public function getKlasse(): ?Klasse
    {
        return $this->klasse;
    }

    public function setKlasse(?Klasse $klasse): static
    {
        $this->klasse = $klasse;

        return $this;
    }

    public function getFach(): ?Fach
    {
        return $this->fach;
    }

    public function setFach(?Fach $fach): static
    {
        $this->fach = $fach;

        return $this;
    }

    public function getLehrer(): ?Lehrer
    {
        return $this->lehrer;
    }

    public function setLehrer(?Lehrer $lehrer): static
    {
        $this->lehrer = $lehrer;

        return $this;
    }

    public function getWunsch(): ?Wunsch
    {
        return $this->wunsch;
    }

    public function setWunsch(?Wunsch $wunsch): static
    {
        $this->wunsch = $wunsch;

        return $this;
    }

    public function getStunden(): ?int
    {
        return $this->stunden;
    }

    public function setStunden(int $stunden): static
    {
        $this->stunden = $stunden;

        return $this;
    }

    public function getZugeteiltVon(): ?User
    {
        return $this->zugeteiltVon;
    }

    public function setZugeteiltVon(?User $zugeteiltVon): static
    {
        $this->zugeteiltVon = $zugeteiltVon;

        return $this;
    }
}
