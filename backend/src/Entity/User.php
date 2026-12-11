<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
#[ORM\Table(name: '`user`')] // "user" ist in PostgreSQL/SQL-Standard reserviert → Quoting
class User
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'user_id', type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'email', type: Types::STRING, length: 180, unique: true)]
    private ?string $email = null;

    #[ORM\Column(name: 'passwort_hash', type: Types::STRING, length: 255, nullable: true)]
    private ?string $passwortHash = null;

    #[ORM\Column(name: 'ms_oid', type: Types::STRING, length: 36, nullable: true)]
    private ?string $msOid = null;

    #[ORM\Column(name: 'muss_passwort_aendern', type: Types::BOOLEAN)]
    private bool $mussPasswortAendern = false;

    #[ORM\ManyToOne(targetEntity: Role::class, inversedBy: 'users')]
    #[ORM\JoinColumn(name: 'role_id', referencedColumnName: 'role_id', nullable: false)]
    private ?Role $role = null;

    /**
     * @var Collection<int, OtpToken>
     */
    #[ORM\OneToMany(targetEntity: OtpToken::class, mappedBy: 'user')]
    private Collection $otpTokens;

    /**
     * Pflicht-Beziehung laut ER-Modell (1:1, beide Seiten verpflichtend):
     * Jeder User ist ein Lehrer. Die DB erzwingt nur LEHRER.user_id NOT NULL,
     * die Gegenrichtung wird hier in der Anwendung sichergestellt.
     */
    #[ORM\OneToOne(targetEntity: Lehrer::class, mappedBy: 'user', cascade: ['persist'])]
    #[Assert\NotNull(message: 'Jeder User muss einem Lehrer zugeordnet sein.')]
    private ?Lehrer $lehrer = null;

    /**
     * Zuteilungen, die dieser User vorgenommen hat (ZUTEILUNG.zugeteilt_von).
     *
     * @var Collection<int, Zuteilung>
     */
    #[ORM\OneToMany(targetEntity: Zuteilung::class, mappedBy: 'zugeteiltVon')]
    private Collection $vergebeneZuteilungen;

    public function __construct()
    {
        $this->otpTokens = new ArrayCollection();
        $this->vergebeneZuteilungen = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getPasswortHash(): ?string
    {
        return $this->passwortHash;
    }

    public function setPasswortHash(?string $passwortHash): static
    {
        $this->passwortHash = $passwortHash;

        return $this;
    }

    public function getMsOid(): ?string
    {
        return $this->msOid;
    }

    public function setMsOid(?string $msOid): static
    {
        $this->msOid = $msOid;

        return $this;
    }

    public function isMussPasswortAendern(): bool
    {
        return $this->mussPasswortAendern;
    }

    public function setMussPasswortAendern(bool $mussPasswortAendern): static
    {
        $this->mussPasswortAendern = $mussPasswortAendern;

        return $this;
    }

    public function getRole(): ?Role
    {
        return $this->role;
    }

    public function setRole(?Role $role): static
    {
        $this->role = $role;

        return $this;
    }

    /**
     * @return Collection<int, OtpToken>
     */
    public function getOtpTokens(): Collection
    {
        return $this->otpTokens;
    }

    public function addOtpToken(OtpToken $otpToken): static
    {
        if (!$this->otpTokens->contains($otpToken)) {
            $this->otpTokens->add($otpToken);
            $otpToken->setUser($this);
        }

        return $this;
    }

    public function removeOtpToken(OtpToken $otpToken): static
    {
        if ($this->otpTokens->removeElement($otpToken)) {
            if ($otpToken->getUser() === $this) {
                $otpToken->setUser(null);
            }
        }

        return $this;
    }

    public function getLehrer(): ?Lehrer
    {
        return $this->lehrer;
    }

    public function setLehrer(Lehrer $lehrer): static
    {
        if ($lehrer->getUser() !== $this) {
            $lehrer->setUser($this);
        }

        $this->lehrer = $lehrer;

        return $this;
    }

    #[ORM\PrePersist]
    public function pruefeLehrerVorhanden(): void
    {
        if ($this->lehrer === null) {
            throw new \LogicException('Ein User kann nicht ohne zugehörigen Lehrer gespeichert werden.');
        }
    }

    /**
     * @return Collection<int, Zuteilung>
     */
    public function getVergebeneZuteilungen(): Collection
    {
        return $this->vergebeneZuteilungen;
    }

    public function addVergebeneZuteilung(Zuteilung $zuteilung): static
    {
        if (!$this->vergebeneZuteilungen->contains($zuteilung)) {
            $this->vergebeneZuteilungen->add($zuteilung);
            $zuteilung->setZugeteiltVon($this);
        }

        return $this;
    }

    public function removeVergebeneZuteilung(Zuteilung $zuteilung): static
    {
        if ($this->vergebeneZuteilungen->removeElement($zuteilung)) {
            if ($zuteilung->getZugeteiltVon() === $this) {
                $zuteilung->setZugeteiltVon(null);
            }
        }

        return $this;
    }
}
