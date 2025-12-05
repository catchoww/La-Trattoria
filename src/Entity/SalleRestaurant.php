<?php

namespace App\Entity;

use App\Repository\SalleRestaurantRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SalleRestaurantRepository::class)]
class SalleRestaurant
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?float $longueurSalle = null;

    #[ORM\Column]
    private ?float $largeurSalle = null;

    #[ORM\Column]
    private ?int $etageSalle = null;

    #[ORM\Column]
    private ?bool $handiSalle = null;

    #[ORM\Column]
    private ?int $nbLimTables = null;

    #[ORM\Column]
    private ?int $idResto = null;

    #[ORM\OneToOne(mappedBy: 'laSalleR', cascade: ['persist', 'remove'])]
    private ?Restaurant $leResto = null;

    /**
     * @var Collection<int, Tables>
     */
    #[ORM\OneToMany(targetEntity: Tables::class, mappedBy: 'laSalleResto')]
    private Collection $lesTables;

    /**
     * @var Collection<int, Serveur>
     */
    #[ORM\OneToMany(targetEntity: Serveur::class, mappedBy: 'salle')]
    private Collection $serveurs;

    public function __construct()
    {
        $this->lesTables = new ArrayCollection();
        $this->serveurs = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLongueurSalle(): ?float
    {
        return $this->longueurSalle;
    }

    public function setLongueurSalle(float $longueurSalle): static
    {
        $this->longueurSalle = $longueurSalle;

        return $this;
    }

    public function getLargeurSalle(): ?float
    {
        return $this->largeurSalle;
    }

    public function setLargeurSalle(float $largeurSalle): static
    {
        $this->largeurSalle = $largeurSalle;

        return $this;
    }

    public function getEtageSalle(): ?int
    {
        return $this->etageSalle;
    }

    public function setEtageSalle(int $etageSalle): static
    {
        $this->etageSalle = $etageSalle;

        return $this;
    }

    public function isHandiSalle(): ?bool
    {
        return $this->handiSalle;
    }

    public function setHandiSalle(bool $handiSalle): static
    {
        $this->handiSalle = $handiSalle;

        return $this;
    }

    public function getNbLimTables(): ?int
    {
        return $this->nbLimTables;
    }

    public function setNbLimTables(int $nbLimTables): static
    {
        $this->nbLimTables = $nbLimTables;

        return $this;
    }

    public function getIdResto(): ?int
    {
        return $this->idResto;
    }

    public function setIdResto(int $idResto): static
    {
        $this->idResto = $idResto;

        return $this;
    }

    public function getLeResto(): ?Restaurant
    {
        return $this->leResto;
    }

    public function setLeResto(?Restaurant $leResto): static
    {
        // unset the owning side of the relation if necessary
        if ($leResto === null && $this->leResto !== null) {
            $this->leResto->setLaSalleR(null);
        }

        // set the owning side of the relation if necessary
        if ($leResto !== null && $leResto->getLaSalleR() !== $this) {
            $leResto->setLaSalleR($this);
        }

        $this->leResto = $leResto;

        return $this;
    }

    /**
     * @return Collection<int, Tables>
     */
    public function getLesTables(): Collection
    {
        return $this->lesTables;
    }

    public function addLesTable(Tables $lesTable): static
    {
        if (!$this->lesTables->contains($lesTable)) {
            $this->lesTables->add($lesTable);
            $lesTable->setLaSalleResto($this);
        }

        return $this;
    }

    public function removeLesTable(Tables $lesTable): static
    {
        if ($this->lesTables->removeElement($lesTable)) {
            // set the owning side to null (unless already changed)
            if ($lesTable->getLaSalleResto() === $this) {
                $lesTable->setLaSalleResto(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Serveur>
     */
    public function getServeurs(): Collection
    {
        return $this->serveurs;
    }

    public function addServeur(Serveur $serveur): static
    {
        if (!$this->serveurs->contains($serveur)) {
            $this->serveurs->add($serveur);
            $serveur->setSalle($this);
        }

        return $this;
    }

    public function removeServeur(Serveur $serveur): static
    {
        if ($this->serveurs->removeElement($serveur)) {
            // set the owning side to null (unless already changed)
            if ($serveur->getSalle() === $this) {
                $serveur->setSalle(null);
            }
        }

        return $this;
    }
}
