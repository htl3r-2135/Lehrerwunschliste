<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'otp_token')]
class OtpToken
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'otp_id', type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'otpTokens')]
    #[ORM\JoinColumn(name: 'user_id', referencedColumnName: 'user_id', nullable: false)]
    private ?User $user = null;

    #[ORM\Column(name: 'code_hash', type: Types::STRING, length: 255)]
    private ?string $codeHash = null;

    #[ORM\Column(name: 'gueltig_bis', type: Types::DATETIME_IMMUTABLE)]
    private ?\DateTimeImmutable $gueltigBis = null;

    #[ORM\Column(name: 'verwendet', type: Types::BOOLEAN)]
    private bool $verwendet = false;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getCodeHash(): ?string
    {
        return $this->codeHash;
    }

    public function setCodeHash(string $codeHash): static
    {
        $this->codeHash = $codeHash;

        return $this;
    }

    public function getGueltigBis(): ?\DateTimeImmutable
    {
        return $this->gueltigBis;
    }

    public function setGueltigBis(\DateTimeImmutable $gueltigBis): static
    {
        $this->gueltigBis = $gueltigBis;

        return $this;
    }

    public function isVerwendet(): bool
    {
        return $this->verwendet;
    }

    public function setVerwendet(bool $verwendet): static
    {
        $this->verwendet = $verwendet;

        return $this;
    }
}
