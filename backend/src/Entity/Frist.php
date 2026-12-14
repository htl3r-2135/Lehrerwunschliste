<?php

namespace App\Entity;

use App\Repository\FristRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FristRepository::class)]
#[ORM\Table(name: 'frist')]
class Frist
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'frist_id', type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Schuljahr::class, inversedBy: 'fristen')]
    #[ORM\JoinColumn(name: 'schuljahr_id', referencedColumnName: 'schuljahr_id', nullable: false)]
    private ?Schuljahr $schuljahr = null;

    /** Art der Frist; Wertebereich im ER-Modell nicht definiert → freier String */
    #[ORM\Column(name: 'typ', type: Types::STRING, length: 50)]
    private ?string $typ = null;

    #[ORM\Column(name: 'datum', type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $datum = null;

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

    public function getTyp(): ?string
    {
        return $this->typ;
    }

    public function setTyp(string $typ): static
    {
        $this->typ = $typ;

        return $this;
    }

    public function getDatum(): ?\DateTimeImmutable
    {
        return $this->datum;
    }

    public function setDatum(\DateTimeImmutable $datum): static
    {
        $this->datum = $datum;

        return $this;
    }
}
