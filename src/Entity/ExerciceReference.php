<?php

namespace App\Entity;

use App\Repository\ExerciceReferenceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use App\Entity\MuscleReference;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ExerciceReferenceRepository::class)]
class ExerciceReference
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\ManyToOne(inversedBy: 'exerciceReferences')]
    #[ORM\JoinColumn(nullable: false)]
    private ?MuscleReference $idMuscleReference = null;

    #[ORM\ManyToOne(inversedBy: 'exerciceReferences')]
    private ?user $idChampion = null;

    #[ORM\Column(nullable: true)]
    private ?int $prChampion = null;

    /**
     * @var Collection<int, ExerciceSeance>
     */
    #[ORM\OneToMany(targetEntity: ExerciceSeance::class, mappedBy: 'idExerciceReference')]
    private Collection $exerciceSeances;

    public function __construct()
    {
        $this->exerciceSeances = new ArrayCollection();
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

    public function getIdMuscleReference(): ?MuscleReference
    {
        return $this->idMuscleReference;
    }

    public function setIdMuscleReference(?MuscleReference $idMuscleReference): static
    {
        $this->idMuscleReference = $idMuscleReference;

        return $this;
    }

    public function getIdChampion(): ?user
    {
        return $this->idChampion;
    }

    public function setIdChampion(?user $idChampion): static
    {
        $this->idChampion = $idChampion;

        return $this;
    }

    public function getPrChampion(): ?int
    {
        return $this->prChampion;
    }

    public function setPrChampion(?int $prChampion): static
    {
        $this->prChampion = $prChampion;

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
            $exerciceSeance->setIdExerciceReference($this);
        }

        return $this;
    }

    public function removeExerciceSeance(ExerciceSeance $exerciceSeance): static
    {
        if ($this->exerciceSeances->removeElement($exerciceSeance)) {
            // set the owning side to null (unless already changed)
            if ($exerciceSeance->getIdExerciceReference() === $this) {
                $exerciceSeance->setIdExerciceReference(null);
            }
        }

        return $this;
    }
}
