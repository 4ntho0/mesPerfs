<?php

namespace App\Entity;

use App\Repository\ExerciceSeanceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ExerciceSeanceRepository::class)]
class ExerciceSeance
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'exerciceSeances')]
    #[ORM\JoinColumn(nullable: false)]
    private ?ExerciceReference $idExerciceReference = null;

    #[ORM\ManyToOne(inversedBy: 'exerciceSeances')]
    #[ORM\JoinColumn(nullable: false)]
    private ?MuscleSeance $idMuscleSeance = null;

    #[ORM\Column]
    private ?int $ordre = null;

    #[ORM\Column]
    private ?int $xpGagnee = null;

    /**
     * @var Collection<int, Serie>
     */
    #[ORM\OneToMany(targetEntity: Serie::class, mappedBy: 'idExercice')]
    private Collection $series;

    public function __construct()
    {
        $this->series = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getIdMuscleSeance(): ?MuscleSeance
    {
        return $this->idMuscleSeance;
    }

    public function setIdMuscleSeance(?MuscleSeance $idMuscleSeance): static
    {
        $this->idMuscleSeance = $idMuscleSeance;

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

    public function getXpGagnee(): ?int
    {
        return $this->xpGagnee;
    }

    public function setXpGagnee(int $xpGagnee): static
    {
        $this->xpGagnee = $xpGagnee;

        return $this;
    }

    /**
     * @return Collection<int, Serie>
     */
    public function getSeries(): Collection
    {
        return $this->series;
    }

    public function addSeries(Serie $series): static
    {
        if (!$this->series->contains($series)) {
            $this->series->add($series);
            $series->setIdExercice($this);
        }

        return $this;
    }

    public function removeSeries(Serie $series): static
    {
        if ($this->series->removeElement($series)) {
            // set the owning side to null (unless already changed)
            if ($series->getIdExercice() === $this) {
                $series->setIdExercice(null);
            }
        }

        return $this;
    }
}
