<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'kompetenz')]
class Kompetenz
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'kompetenz_id', type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'bezeichnung', type: Types::STRING, length: 100)]
    private ?string $bezeichnung = null;

    /**
     * N:M über LEHRER_KOMPETENZ (Inverse Side, Owning Side ist Lehrer::$kompetenzen).
     *
     * @var Collection<int, Lehrer>
     */
    #[ORM\ManyToMany(targetEntity: Lehrer::class, mappedBy: 'kompetenzen')]
    private Collection $lehrer;

    public function __construct()
    {
        $this->lehrer = new ArrayCollection();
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

    /**
     * @return Collection<int, Lehrer>
     */
    public function getLehrer(): Collection
    {
        return $this->lehrer;
    }

    public function addLehrer(Lehrer $lehrer): static
    {
        if (!$this->lehrer->contains($lehrer)) {
            $this->lehrer->add($lehrer);
            $lehrer->addKompetenz($this);
        }

        return $this;
    }

    public function removeLehrer(Lehrer $lehrer): static
    {
        if ($this->lehrer->removeElement($lehrer)) {
            $lehrer->removeKompetenz($this);
        }

        return $this;
    }
}
