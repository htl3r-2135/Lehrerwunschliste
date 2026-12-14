<?php

namespace App\Entity;

use App\Enum\FachArt;
use App\Repository\FachRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FachRepository::class)]
#[ORM\Table(name: 'fach')]
class Fach
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'fach_id', type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'name', type: Types::STRING, length: 100)]
    private ?string $name = null;

    #[ORM\Column(name: 'art', type: Types::STRING, length: 20, enumType: FachArt::class)]
    private ?FachArt $art = null;

    #[ORM\Column(name: 'wochenstunden', type: Types::SMALLINT)]
    private ?int $wochenstunden = null;

    /** Semantik im ER-Modell nicht festgelegt – siehe Annahmen (Teilungszahl, nullable) */
    #[ORM\Column(name: 'gruppenteiler', type: Types::SMALLINT, nullable: true)]
    private ?int $gruppenteiler = null;

    /**
     * N:M über die Zwischentabelle FACH_VERANTWORTLICHER (Owning Side).
     *
     * @var Collection<int, Lehrer>
     */
    #[ORM\ManyToMany(targetEntity: Lehrer::class, inversedBy: 'verantworteteFaecher')]
    #[ORM\JoinTable(name: 'fach_verantwortlicher')]
    #[ORM\JoinColumn(name: 'fach_id', referencedColumnName: 'fach_id', nullable: false)]
    #[ORM\InverseJoinColumn(name: 'lehrer_id', referencedColumnName: 'lehrer_id', nullable: false)]
    private Collection $verantwortliche;

    /**
     * N:M über die Zwischentabelle FACH_ABTEILUNG (Owning Side).
     *
     * @var Collection<int, Abteilung>
     */
    #[ORM\ManyToMany(targetEntity: Abteilung::class, inversedBy: 'faecher')]
    #[ORM\JoinTable(name: 'fach_abteilung')]
    #[ORM\JoinColumn(name: 'fach_id', referencedColumnName: 'fach_id', nullable: false)]
    #[ORM\InverseJoinColumn(name: 'abteilung_id', referencedColumnName: 'abteilung_id', nullable: false)]
    private Collection $abteilungen;

    /**
     * Schulstufen (1–5), in denen das Fach unterrichtet wird (FACH_SCHULSTUFE).
     *
     * @var Collection<int, FachSchulstufe>
     */
    #[ORM\OneToMany(targetEntity: FachSchulstufe::class, mappedBy: 'fach', orphanRemoval: true)]
    private Collection $schulstufen;

    /**
     * @var Collection<int, Wunsch>
     */
    #[ORM\OneToMany(targetEntity: Wunsch::class, mappedBy: 'fach')]
    private Collection $wuensche;

    /**
     * @var Collection<int, Zuteilung>
     */
    #[ORM\OneToMany(targetEntity: Zuteilung::class, mappedBy: 'fach')]
    private Collection $zuteilungen;

    public function __construct()
    {
        $this->verantwortliche = new ArrayCollection();
        $this->abteilungen = new ArrayCollection();
        $this->schulstufen = new ArrayCollection();
        $this->wuensche = new ArrayCollection();
        $this->zuteilungen = new ArrayCollection();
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

    public function getArt(): ?FachArt
    {
        return $this->art;
    }

    public function setArt(FachArt $art): static
    {
        $this->art = $art;

        return $this;
    }

    public function getWochenstunden(): ?int
    {
        return $this->wochenstunden;
    }

    public function setWochenstunden(int $wochenstunden): static
    {
        $this->wochenstunden = $wochenstunden;

        return $this;
    }

    public function getGruppenteiler(): ?int
    {
        return $this->gruppenteiler;
    }

    public function setGruppenteiler(?int $gruppenteiler): static
    {
        $this->gruppenteiler = $gruppenteiler;

        return $this;
    }

    /**
     * @return Collection<int, Lehrer>
     */
    public function getVerantwortliche(): Collection
    {
        return $this->verantwortliche;
    }

    public function addVerantwortlicher(Lehrer $lehrer): static
    {
        if (!$this->verantwortliche->contains($lehrer)) {
            $this->verantwortliche->add($lehrer);
            $lehrer->addVerantwortetesFach($this);
        }

        return $this;
    }

    public function removeVerantwortlicher(Lehrer $lehrer): static
    {
        if ($this->verantwortliche->removeElement($lehrer)) {
            $lehrer->removeVerantwortetesFach($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Abteilung>
     */
    public function getAbteilungen(): Collection
    {
        return $this->abteilungen;
    }

    public function addAbteilung(Abteilung $abteilung): static
    {
        if (!$this->abteilungen->contains($abteilung)) {
            $this->abteilungen->add($abteilung);
            $abteilung->addFach($this);
        }

        return $this;
    }

    public function removeAbteilung(Abteilung $abteilung): static
    {
        if ($this->abteilungen->removeElement($abteilung)) {
            $abteilung->removeFach($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, FachSchulstufe>
     */
    public function getSchulstufen(): Collection
    {
        return $this->schulstufen;
    }

    public function addSchulstufe(FachSchulstufe $fachSchulstufe): static
    {
        if ($fachSchulstufe->getFach() !== $this) {
            throw new \InvalidArgumentException('Die FachSchulstufe gehört zu einem anderen Fach.');
        }

        if (!$this->schulstufen->contains($fachSchulstufe)) {
            $this->schulstufen->add($fachSchulstufe);
        }

        return $this;
    }

    /**
     * Entfernt die Schulstufe; durch orphanRemoval wird der Datensatz beim Flush gelöscht
     * (der Fremdschlüssel ist Teil des Primärschlüssels und kann nicht auf NULL gesetzt werden).
     */
    public function removeSchulstufe(FachSchulstufe $fachSchulstufe): static
    {
        $this->schulstufen->removeElement($fachSchulstufe);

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
            $wunsch->setFach($this);
        }

        return $this;
    }

    public function removeWunsch(Wunsch $wunsch): static
    {
        if ($this->wuensche->removeElement($wunsch)) {
            if ($wunsch->getFach() === $this) {
                $wunsch->setFach(null);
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
            $zuteilung->setFach($this);
        }

        return $this;
    }

    public function removeZuteilung(Zuteilung $zuteilung): static
    {
        if ($this->zuteilungen->removeElement($zuteilung)) {
            if ($zuteilung->getFach() === $this) {
                $zuteilung->setFach(null);
            }
        }

        return $this;
    }
}
