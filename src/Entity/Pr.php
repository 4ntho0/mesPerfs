<?php

namespace App\Entity;

use App\Repository\PrRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PrRepository::class)]
class Pr
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'prs')]
    private ?User $idUser = null;

    #[ORM\ManyToOne(inversedBy: 'prs')]
    private ?ExerciceReference $idExerciceReference = null;

    #[ORM\Column]
    private ?float $poids = null;

    #[ORM\Column]
    private ?\DateTime $date = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdUser(): ?User
    {
        return $this->idUser;
    }

    public function setIdUser(?User $idUser): static
    {
        $this->idUser = $idUser;

        return $this;
    }

    public function getIdExerciceReference(): ?ExerciceReference
    {
        return $this->idExerciceReference;
    }
 
    public function setIdExerciceReference(?ExerciceReference $idExerciceReference): static
    {
        $this->idExerciceReference = $idExerciceReference;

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

    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    public function setDate(\DateTime $date): static
    {
        $this->date = $date;

        return $this;
    }
}
