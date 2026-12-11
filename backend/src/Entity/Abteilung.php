<?php

namespace App\Entity;

use App\Repository\AbteilungRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AbteilungRepository::class)]
#[ORM\Table(name: 'abteilung')]
class Abteilung
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'abteilung_id', type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'name', type: Types::STRING, length: 100)]
    private ?string $name = null;

    /**
     * @var Collection<int, Klasse>
     */
    #[ORM\OneToMany(targetEntity: Klasse::class, mappedBy: 'abteilung')]
    private Collection $klassen;

    /**
     * N:M über FACH_ABTEILUNG (Inverse Side, Owning Side ist Fach::$abteilungen).
     *
     * @var Collection<int, Fach>
     */
    #[ORM\ManyToMany(targetEntity: Fach::class, mappedBy: 'abteilungen')]
    private Collection $faecher;

    public function __construct()
    {
        $this->klassen = new ArrayCollection();
        $this->faecher = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return Collection<int, Klasse>
     */
    public function getKlassen(): Collection
    {
        return $this->klassen;
    }

    public function addKlasse(Klasse $klasse): static
    {
        if (!$this->klassen->contains($klasse)) {
            $this->klassen->add($klasse);
            $klasse->setAbteilung($this);
        }

        return $this;
    }

    public function removeKlasse(Klasse $klasse): static
    {
        if ($this->klassen->removeElement($klasse)) {
            if ($klasse->getAbteilung() === $this) {
                $klasse->setAbteilung(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Fach>
     */
    public function getFaecher(): Collection
    {
        return $this->faecher;
    }

    public function addFach(Fach $fach): static
    {
        if (!$this->faecher->contains($fach)) {
            $this->faecher->add($fach);
            $fach->addAbteilung($this);
        }

        return $this;
    }

    public function removeFach(Fach $fach): static
    {
        if ($this->faecher->removeElement($fach)) {
            $fach->removeAbteilung($this);
        }

        return $this;
    }
}
