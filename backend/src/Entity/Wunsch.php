<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'wunsch')]
class Wunsch
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'wunsch_id', type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Schuljahr::class, inversedBy: 'wuensche')]
    #[ORM\JoinColumn(name: 'schuljahr_id', referencedColumnName: 'schuljahr_id', nullable: false)]
    private ?Schuljahr $schuljahr = null;

    #[ORM\ManyToOne(targetEntity: Lehrer::class, inversedBy: 'wuensche')]
    #[ORM\JoinColumn(name: 'lehrer_id', referencedColumnName: 'lehrer_id', nullable: false)]
    private ?Lehrer $lehrer = null;

    #[ORM\ManyToOne(targetEntity: Klasse::class, inversedBy: 'wuensche')]
    #[ORM\JoinColumn(name: 'klasse_id', referencedColumnName: 'klasse_id', nullable: false)]
    private ?Klasse $klasse = null;

    #[ORM\ManyToOne(targetEntity: Fach::class, inversedBy: 'wuensche')]
    #[ORM\JoinColumn(name: 'fach_id', referencedColumnName: 'fach_id', nullable: false)]
    private ?Fach $fach = null;

    #[ORM\Column(name: 'stunden', type: Types::SMALLINT)]
    private ?int $stunden = null;

    #[ORM\Column(name: 'nachricht', type: Types::TEXT, nullable: true)]
    private ?string $nachricht = null;

    #[ORM\Column(name: 'created_at', type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $createdAt;

    /**
     * Zuteilungen, die aus diesem Wunsch entstanden sind (0..n).
     *
     * @var Collection<int, Zuteilung>
     */
    #[ORM\OneToMany(targetEntity: Zuteilung::class, mappedBy: 'wunsch')]
    private Collection $zuteilungen;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->zuteilungen = new ArrayCollection();
    }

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

    public function getLehrer(): ?Lehrer
    {
        return $this->lehrer;
    }

    public function setLehrer(?Lehrer $lehrer): static
    {
        $this->lehrer = $lehrer;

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

    public function getStunden(): ?int
    {
        return $this->stunden;
    }

    public function setStunden(int $stunden): static
    {
        $this->stunden = $stunden;

        return $this;
    }

    public function getNachricht(): ?string
    {
        return $this->nachricht;
    }

    public function setNachricht(?string $nachricht): static
    {
        $this->nachricht = $nachricht;

        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    /**
     * @return Collection<int, Zuteilung>
     */
    public function getZuteilungen(): Collection
    {
        return $this->zuteilungen;
    }

    public function addZuteilung(Zuteilung $zuteilung): static
    {
        if (!$this->zuteilungen->contains($zuteilung)) {
            $this->zuteilungen->add($zuteilung);
            $zuteilung->setWunsch($this);
        }

        return $this;
    }

    public function removeZuteilung(Zuteilung $zuteilung): static
    {
        if ($this->zuteilungen->removeElement($zuteilung)) {
            if ($zuteilung->getWunsch() === $this) {
                $zuteilung->setWunsch(null);
            }
        }

        return $this;
    }
}
