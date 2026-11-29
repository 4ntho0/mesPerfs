<?php

namespace App\Entity;

use App\Repository\SeanceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SeanceRepository::class)]
class Seance
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'seances')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $idUser = null;

    #[ORM\Column]
    private ?\DateTime $date = null;

    #[ORM\Column(type: Types::TIME_MUTABLE)]
    private ?\DateTime $heureDebut = null;

    #[ORM\Column(type: Types::TIME_MUTABLE, nullable: true)]
    private ?\DateTime $heureFin = null;

    #[ORM\Column(nullable: true)]
    private ?int $xpGagnee = null;

    /**
     * @var Collection<int, MuscleSeance>
     */
    #[ORM\OneToMany(targetEntity: MuscleSeance::class, mappedBy: 'idSeance')]
    private Collection $muscleSeances;

    public function __construct()
    {
        $this->muscleSeances = new ArrayCollection();
    }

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

    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    public function setDate(\DateTime $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getHeureDebut(): ?\DateTime
    {
        return $this->heureDebut;
    }

    public function setHeureDebut(\DateTime $heureDebut): static
    {
        $this->heureDebut = $heureDebut;

        return $this;
    }

    public function getHeureFin(): ?\DateTime
    {
        return $this->heureFin;
    }

    public function setHeureFin(?\DateTime $heureFin): static
    {
        $this->heureFin = $heureFin;

        return $this;
    }

    public function getXpGagnee(): ?int
    {
        return $this->xpGagnee;
    }

    public function setXpGagnee(?int $xpGagnee): static
    {
        $this->xpGagnee = $xpGagnee;

        return $this;
    }

    #[ORM\Column(options: ['default' => false])]
    private bool $clotureeAutomatiquement = false;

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
            $muscleSeance->setIdSeance($this);
        }

        return $this;
    }

    public function removeMuscleSeance(MuscleSeance $muscleSeance): static
    {
        if ($this->muscleSeances->removeElement($muscleSeance)) {
            // set the owning side to null (unless already changed)
            if ($muscleSeance->getIdSeance() === $this) {
                $muscleSeance->setIdSeance(null);
            }
        }

        return $this;
    }
    public function isClotureeAutomatiquement(): bool
    {
        return $this->clotureeAutomatiquement;
    }

    public function setClotureeAutomatiquement(bool $clotureeAutomatiquement): static
    {
        $this->clotureeAutomatiquement = $clotureeAutomatiquement;

        return $this;
    }

}
