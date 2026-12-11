<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'lehrer')]
class Lehrer
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'lehrer_id', type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\OneToOne(targetEntity: User::class, inversedBy: 'lehrer')]
    #[ORM\JoinColumn(name: 'user_id', referencedColumnName: 'user_id', unique: true, nullable: false)]
    private ?User $user = null;

    #[ORM\Column(name: 'kuerzel', type: Types::STRING, length: 10, unique: true)]
    private ?string $kuerzel = null;

    #[ORM\Column(name: 'name', type: Types::STRING, length: 255)]
    private ?string $name = null;

    #[ORM\Column(name: 'wochenstunden', type: Types::SMALLINT)]
    private ?int $wochenstunden = null;

    #[ORM\Column(name: 'karenz_von', type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $karenzVon = null;

    #[ORM\Column(name: 'karenz_bis', type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $karenzBis = null;

    #[ORM\Column(name: 'teilzeit_hinweis', type: Types::STRING, length: 255, nullable: true)]
    private ?string $teilzeitHinweis = null;

    /**
     * N:M über die Zwischentabelle LEHRER_KOMPETENZ (Owning Side).
     *
     * @var Collection<int, Kompetenz>
     */
    #[ORM\ManyToMany(targetEntity: Kompetenz::class, inversedBy: 'lehrer')]
    #[ORM\JoinTable(name: 'lehrer_kompetenz')]
    #[ORM\JoinColumn(name: 'lehrer_id', referencedColumnName: 'lehrer_id', nullable: false)]
    #[ORM\InverseJoinColumn(name: 'kompetenz_id', referencedColumnName: 'kompetenz_id', nullable: false)]
    private Collection $kompetenzen;

    /**
     * N:M über die Zwischentabelle FACH_VERANTWORTLICHER (Inverse Side, Owning Side ist Fach::$verantwortliche).
     *
     * @var Collection<int, Fach>
     */
    #[ORM\ManyToMany(targetEntity: Fach::class, mappedBy: 'verantwortliche')]
    private Collection $verantworteteFaecher;

    /**
     * @var Collection<int, Wunsch>
     */
    #[ORM\OneToMany(targetEntity: Wunsch::class, mappedBy: 'lehrer')]
    private Collection $wuensche;

    /**
     * @var Collection<int, Zuteilung>
     */
    #[ORM\OneToMany(targetEntity: Zuteilung::class, mappedBy: 'lehrer')]
    private Collection $zuteilungen;

    public function __construct()
    {
        $this->kompetenzen = new ArrayCollection();
        $this->verantworteteFaecher = new ArrayCollection();
        $this->wuensche = new ArrayCollection();
        $this->zuteilungen = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(User $user): static
    {
        $this->user = $user;

        // Gegenseite synchron halten (User::$lehrer)
        if ($user->getLehrer() !== $this) {
            $user->setLehrer($this);
        }

        return $this;
    }

    public function getKuerzel(): ?string
    {
        return $this->kuerzel;
    }

    public function setKuerzel(string $kuerzel): static
    {
        $this->kuerzel = $kuerzel;

        return $this;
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

    public function getWochenstunden(): ?int
    {
        return $this->wochenstunden;
    }

    public function setWochenstunden(int $wochenstunden): static
    {
        $this->wochenstunden = $wochenstunden;

        return $this;
    }

    public function getKarenzVon(): ?\DateTimeImmutable
    {
        return $this->karenzVon;
    }

    public function setKarenzVon(?\DateTimeImmutable $karenzVon): static
    {
        $this->karenzVon = $karenzVon;

        return $this;
    }

    public function getKarenzBis(): ?\DateTimeImmutable
    {
        return $this->karenzBis;
    }

    public function setKarenzBis(?\DateTimeImmutable $karenzBis): static
    {
        $this->karenzBis = $karenzBis;

        return $this;
    }

    public function getTeilzeitHinweis(): ?string
    {
        return $this->teilzeitHinweis;
    }

    public function setTeilzeitHinweis(?string $teilzeitHinweis): static
    {
        $this->teilzeitHinweis = $teilzeitHinweis;

        return $this;
    }

    /**
     * @return Collection<int, Kompetenz>
     */
    public function getKompetenzen(): Collection
    {
        return $this->kompetenzen;
    }

    public function addKompetenz(Kompetenz $kompetenz): static
    {
        if (!$this->kompetenzen->contains($kompetenz)) {
            $this->kompetenzen->add($kompetenz);
            $kompetenz->addLehrer($this);
        }

        return $this;
    }

    public function removeKompetenz(Kompetenz $kompetenz): static
    {
        if ($this->kompetenzen->removeElement($kompetenz)) {
            $kompetenz->removeLehrer($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Fach>
     */
    public function getVerantworteteFaecher(): Collection
    {
        return $this->verantworteteFaecher;
    }

    public function addVerantwortetesFach(Fach $fach): static
    {
        if (!$this->verantworteteFaecher->contains($fach)) {
            $this->verantworteteFaecher->add($fach);
            $fach->addVerantwortlicher($this);
        }

        return $this;
    }

    public function removeVerantwortetesFach(Fach $fach): static
    {
        if ($this->verantworteteFaecher->removeElement($fach)) {
            $fach->removeVerantwortlicher($this);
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
            $wunsch->setLehrer($this);
        }

        return $this;
    }

    public function removeWunsch(Wunsch $wunsch): static
    {
        if ($this->wuensche->removeElement($wunsch)) {
            if ($wunsch->getLehrer() === $this) {
                $wunsch->setLehrer(null);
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
            $zuteilung->setLehrer($this);
        }

        return $this;
    }

    public function removeZuteilung(Zuteilung $zuteilung): static
    {
        if ($this->zuteilungen->removeElement($zuteilung)) {
            if ($zuteilung->getLehrer() === $this) {
                $zuteilung->setLehrer(null);
            }
        }

        return $this;
    }
}
