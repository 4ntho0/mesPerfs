<?php

namespace App\Entity;

use App\Repository\MuscleReferenceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MuscleReferenceRepository::class)]
class MuscleReference
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    /**
     * @var Collection<int, ExerciceReference>
     */
    #[ORM\OneToMany(targetEntity: ExerciceReference::class, mappedBy: 'idMuscleReference')]
    private Collection $exerciceReferences;

    /**
     * @var Collection<int, MuscleSeance>
     */
    #[ORM\OneToMany(targetEntity: MuscleSeance::class, mappedBy: 'idMuscleReference')]
    private Collection $muscleSeances;

    public function __construct()
    {
        $this->exerciceReferences = new ArrayCollection();
        $this->muscleSeances = new ArrayCollection();
    }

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

    /**
     * @return Collection<int, ExerciceReference>
     */
    public function getExerciceReferences(): Collection
    {
        return $this->exerciceReferences;
    }

    public function addExerciceReference(ExerciceReference $exerciceReference): static
    {
        if (!$this->exerciceReferences->contains($exerciceReference)) {
            $this->exerciceReferences->add($exerciceReference);
            $exerciceReference->setIdMuscleReference($this);
        }

        return $this;
    }

    public function removeExerciceReference(ExerciceReference $exerciceReference): static
    {
        if ($this->exerciceReferences->removeElement($exerciceReference)) {
            // set the owning side to null (unless already changed)
            if ($exerciceReference->getIdMuscleReference() === $this) {
                $exerciceReference->setIdMuscleReference(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, MuscleSeance>
     */
    public function getMuscleSeances(): Collection
    {
        return $this->muscleSeances;
    }

    public function addMuscleSeance(MuscleSeance $muscleSeance): static
    {
        if (!$this->muscleSeances->contains($muscleSeance)) {
            $this->muscleSeances->add($muscleSeance);
            $muscleSeance->setIdMuscleReference($this);
        }

        return $this;
    }

    public function removeMuscleSeance(MuscleSeance $muscleSeance): static
    {
        if ($this->muscleSeances->removeElement($muscleSeance)) {
            // set the owning side to null (unless already changed)
            if ($muscleSeance->getIdMuscleReference() === $this) {
                $muscleSeance->setIdMuscleReference(null);
            }
        }

        return $this;
    }
}
