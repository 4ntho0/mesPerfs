<?php

namespace App\Entity;

use App\Repository\SerieRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SerieRepository::class)]
class Serie
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'series')]
    #[ORM\JoinColumn(nullable: false)]
    private ?exerciceSeance $idExercice = null;

    #[ORM\Column]
    private ?int $ordre = null;

    #[ORM\Column]
    private ?int $repetition = null;

    #[ORM\Column]
    private ?float $poids = null;

    #[ORM\Column]
    private ?int $xpGagnee = 0;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdExercice(): ?exerciceSeance
    {
        return $this->idExercice;
    }

    public function setIdExercice(?exerciceSeance $idExercice): static
    {
        $this->idExercice = $idExercice;

        return $this;
    }

    public function getOrdre(): ?int
    {
        return $this->ordre;
    }

    public function setOrdre(int $ordre): static
    {
        $this->ordre = $ordre;

        return $this;
    }

    public function getRepetition(): ?int
    {
        return $this->repetition;
    }

    public function setRepetition(int $repetition): static
    {
        $this->repetition = $repetition;

        return $this;
    }

    public function getPoids(): ?float
    {
        return $this->poids;
    }

    public function setPoids(float $poids): static
    {
        $this->poids = $poids;

        return $this;
    }

    public function getXpGagnee(): ?int
    {
        return $this->xpGagnee;
    }

    public function setXpGagnee(int $xpGagnee): static
    {
        $this->xpGagnee = $xpGagnee;

        return $this;
    }
}
