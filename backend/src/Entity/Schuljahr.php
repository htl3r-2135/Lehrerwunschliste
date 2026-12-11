<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'schuljahr')]
class Schuljahr
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'schuljahr_id', type: Types::INTEGER)]
    private ?int $id = null;

    /** z. B. "2026/27" */
    #[ORM\Column(name: 'bezeichnung', type: Types::STRING, length: 20)]
    private ?string $bezeichnung = null;

    #[ORM\Column(name: 'ist_aktiv', type: Types::BOOLEAN)]
    private bool $istAktiv = false;

    /**
     * @var Collection<int, Frist>
     */
    #[ORM\OneToMany(targetEntity: Frist::class, mappedBy: 'schuljahr')]
    private Collection $fristen;

    /**
     * @var Collection<int, Wunsch>
     */
    #[ORM\OneToMany(targetEntity: Wunsch::class, mappedBy: 'schuljahr')]
    private Collection $wuensche;

    /**
     * @var Collection<int, Zuteilung>
     */
    #[ORM\OneToMany(targetEntity: Zuteilung::class, mappedBy: 'schuljahr')]
    private Collection $zuteilungen;

    public function __construct()
    {
        $this->fristen = new ArrayCollection();
        $this->wuensche = new ArrayCollection();
        $this->zuteilungen = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBezeichnung(): ?string
    {
        return $this->bezeichnung;
    }

    public function setBezeichnung(string $bezeichnung): static
    {
        $this->bezeichnung = $bezeichnung;

        return $this;
    }

    public function isIstAktiv(): bool
    {
        return $this->istAktiv;
    }

    public function setIstAktiv(bool $istAktiv): static
    {
        $this->istAktiv = $istAktiv;

        return $this;
    }

    /**
     * @return Collection<int, Frist>
     */
    public function getFristen(): Collection
    {
        return $this->fristen;
    }

    public function addFrist(Frist $frist): static
    {
        if (!$this->fristen->contains($frist)) {
            $this->fristen->add($frist);
            $frist->setSchuljahr($this);
        }

        return $this;
    }

    public function removeFrist(Frist $frist): static
    {
        if ($this->fristen->removeElement($frist)) {
            if ($frist->getSchuljahr() === $this) {
                $frist->setSchuljahr(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Wunsch>
     */
    public function getWuensche(): Collection
    {
        return $this->wuensche;
    }

    public function addWunsch(Wunsch $wunsch): static
    {
        if (!$this->wuensche->contains($wunsch)) {
            $this->wuensche->add($wunsch);
            $wunsch->setSchuljahr($this);
        }

        return $this;
    }

    public function removeWunsch(Wunsch $wunsch): static
    {
        if ($this->wuensche->removeElement($wunsch)) {
            if ($wunsch->getSchuljahr() === $this) {
                $wunsch->setSchuljahr(null);
            }
        }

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
            $zuteilung->setSchuljahr($this);
        }

        return $this;
    }

    public function removeZuteilung(Zuteilung $zuteilung): static
    {
        if ($this->zuteilungen->removeElement($zuteilung)) {
            if ($zuteilung->getSchuljahr() === $this) {
                $zuteilung->setSchuljahr(null);
            }
        }

        return $this;
    }
}
