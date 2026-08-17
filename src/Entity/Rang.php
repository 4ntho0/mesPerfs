<?php

namespace App\Entity;

use App\Repository\RangRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RangRepository::class)]
class Rang
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column]
    private ?int $xpMin = null;

    #[ORM\Column]
    private ?int $xpMax = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getXpMin(): ?int
    {
        return $this->xpMin;
    }

    public function setXpMin(int $xpMin): static
    {
        $this->xpMin = $xpMin;

        return $this;
    }

    public function getXpMax(): ?int
    {
        return $this->xpMax;
    }

    public function setXpMax(int $xpMax): static
    {
        $this->xpMax = $xpMax;

        return $this;
    }
}
