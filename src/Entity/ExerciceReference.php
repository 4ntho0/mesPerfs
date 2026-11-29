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
    private ?User $idChampion = null;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $prChampion = null;

    #[ORM\Column]
    private ?int $xpParSerie = 5;

    #[ORM\Column]
    private ?int $xpParExercice = 10;

    #[ORM\Column]
    private ?int $xpParPR = 25;

    #[ORM\Column]
    private ?int $xpParChampion = 50;

    /**
     * @var Collection<int, ExerciceSeance>
     */
    #[ORM\OneToMany(targetEntity: ExerciceSeance::class, mappedBy: 'idExerciceReference')]
    private Collection $exerciceSeances;

    /**
     * @var Collection<int, Pr>
     */
    #[ORM\OneToMany(targetEntity: Pr::class, mappedBy: 'idExerciceReference')]
    private Collection $prs;

    public function __construct()
    {
        $this->exerciceSeances = new ArrayCollection();
        $this->prs = new ArrayCollection();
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

    public function getIdChampion(): ?User
    {
        return $this->idChampion;
    }

    public function setIdChampion(?User $idChampion): static
    {
        $this->idChampion = $idChampion;

        return $this;
    }

    public function getPrChampion(): ?float
    {
        return $this->prChampion;
    }

    public function setPrChampion(?float $prChampion): static
    {
        $this->prChampion = $prChampion;

        return $this;
    }
    public function getXpParSerie(): ?int
    {
        return $this->xpParSerie;
    }

    public function setXpParSerie(int $xpParSerie): static
    {
        $this->xpParSerie = $xpParSerie;

        return $this;
    }

    public function getXpParExercice(): ?int
    {
        return $this->xpParExercice;
    }

    public function setXpParExercice(int $xpParExercice): static
    {
        $this->xpParExercice = $xpParExercice;

        return $this;
    }

    public function getXpParPR(): ?int
    {
        return $this->xpParPR;
    }

    public function setXpParPR(int $xpParPR): static
    {
        $this->xpParPR = $xpParPR;

        return $this;
    }

    public function getXpParChampion(): ?int
    {
        return $this->xpParChampion;
    }

    public function setXpParChampion(int $xpParChampion): static
    {
        $this->xpParChampion = $xpParChampion;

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

    /**
     * @return Collection<int, Pr>
     */
    public function getPrs(): Collection
    {
        return $this->prs;
    }

    public function addPr(Pr $pr): static
    {
        if (!$this->prs->contains($pr)) {
            $this->prs->add($pr);
            $pr->setIdExerciceReference($this);
        }

        return $this;
    }

    public function removePr(Pr $pr): static
    {
        if ($this->prs->removeElement($pr)) {
            // set the owning side to null (unless already changed)
            if ($pr->getIdExerciceReference() === $this) {
                $pr->setIdExerciceReference(null);
            }
        }

        return $this;
    }
}
