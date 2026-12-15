<?php

namespace App\Entity;

use App\Repository\KlasseRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: KlasseRepository::class)]
#[ORM\Table(name: 'klasse')]
class Klasse
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'klasse_id', type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'bezeichnung', type: Types::STRING, length: 20)]
    private ?string $bezeichnung = null;

    #[ORM\Column(name: 'schulstufe', type: Types::SMALLINT)]
    private ?int $schulstufe = null;

    #[ORM\Column(name: 'schueler_anzahl', type: Types::SMALLINT)]
    private ?int $schuelerAnzahl = null;

    #[ORM\ManyToOne(targetEntity: Abteilung::class, inversedBy: 'klassen')]
    #[ORM\JoinColumn(name: 'abteilung_id', referencedColumnName: 'abteilung_id', nullable: false)]
    private ?Abteilung $abteilung = null;

    /**
     * @var Collection<int, Wunsch>
     */
    #[ORM\OneToMany(targetEntity: Wunsch::class, mappedBy: 'klasse')]
    private Collection $wuensche;

    /**
     * @var Collection<int, Zuteilung>
     */
    #[ORM\OneToMany(targetEntity: Zuteilung::class, mappedBy: 'klasse')]
    private Collection $zuteilungen;

    public function __construct()
    {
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

    public function getSchulstufe(): ?int
    {
        return $this->schulstufe;
    }

    public function setSchulstufe(int $schulstufe): static
    {
        $this->schulstufe = $schulstufe;

        return $this;
    }

    public function getSchuelerAnzahl(): ?int
    {
        return $this->schuelerAnzahl;
    }

    public function setSchuelerAnzahl(int $schuelerAnzahl): static
    {
        $this->schuelerAnzahl = $schuelerAnzahl;

        return $this;
    }

    public function getAbteilung(): ?Abteilung
    {
        return $this->abteilung;
    }

    public function setAbteilung(?Abteilung $abteilung): static
    {
        $this->abteilung = $abteilung;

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
            $wunsch->setKlasse($this);
        }

        return $this;
    }

    public function removeWunsch(Wunsch $wunsch): static
    {
        if ($this->wuensche->removeElement($wunsch)) {
            if ($wunsch->getKlasse() === $this) {
                $wunsch->setKlasse(null);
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
            $zuteilung->setKlasse($this);
        }

        return $this;
    }

    public function removeZuteilung(Zuteilung $zuteilung): static
    {
        if ($this->zuteilungen->removeElement($zuteilung)) {
            if ($zuteilung->getKlasse() === $this) {
                $zuteilung->setKlasse(null);
            }
        }

        return $this;
    }
}
