<?php

namespace App\Entity;

use App\Repository\MuscleSeanceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\MuscleReference;

#[ORM\Entity(repositoryClass: MuscleSeanceRepository::class)]
#[ORM\Table(name: 'muscle_seance')]
#[ORM\UniqueConstraint(
    name: 'UNIQ_SEANCE_MUSCLE',
    columns: ['id_seance_id', 'id_muscle_reference_id']
)]
class MuscleSeance
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'muscleSeances')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Seance $idSeance = null;

    #[ORM\Column]
    private ?int $ordre = null;

    /**
     * @var Collection<int, ExerciceSeance>
     */
    #[ORM\OneToMany(targetEntity: ExerciceSeance::class, mappedBy: 'idMuscleSeance')]
    private Collection $exerciceSeances;

    #[ORM\ManyToOne(inversedBy: 'muscleSeances')]
    #[ORM\JoinColumn(nullable: false)]
    private ?MuscleReference $idMuscleReference = null;

    public function __construct()
    {
        $this->exerciceSeances = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdSeance(): ?Seance
    {
        return $this->idSeance;
    }

    public function setIdSeance(?Seance $idSeance): static
    {
        $this->idSeance = $idSeance;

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

    /**
     * @return Collection<int, ExerciceSeance>
     */
    public function getExerciceSeances(): Collection
    {
        return $this->exerciceSeances;
    }

    public function addExerciceSeance(ExerciceSeance $exerciceSeance): static
    {
        if (!$this->exerciceSeances->contains($exerciceSeance)) {
            $this->exerciceSeances->add($exerciceSeance);
            $exerciceSeance->setIdMuscleSeance($this);
        }

        return $this;
    }

    public function removeExerciceSeance(ExerciceSeance $exerciceSeance): static
    {
        if ($this->exerciceSeances->removeElement($exerciceSeance)) {
            if ($exerciceSeance->getIdMuscleSeance() === $this) {
                $exerciceSeance->setIdMuscleSeance(null);
            }
        }

        return $this;
    }

    public function getIdMuscleReference(): ?MuscleReference
    {
        return $this->idMuscleReference;
    }

    public function setIdMuscleReference(?MuscleReference $idMuscleReference): static
    {
        $this->idMuscleReference = $idMuscleReference;

        return $this;
    }
}
