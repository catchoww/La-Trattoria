<?php

namespace App\Entity;

use App\Repository\MetsRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MetsRepository::class)]
class Mets
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nomMets = null;

    #[ORM\Column(length: 255)]
    private ?string $allergies = null;

    #[ORM\Column(length: 255)]
    private ?string $TypeMets = null;

    /**
     * @var Collection<int, Commande>
     */
    #[ORM\ManyToMany(targetEntity: Commande::class, mappedBy: 'lesMets')]
    private Collection $lesComs;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?TypeMets $leType = null;

    /**
     * @var Collection<int, Ingredient>
     */
    #[ORM\ManyToMany(targetEntity: Ingredient::class, inversedBy: 'LesMets')]
    private Collection $lesIngs;

    public function __construct()
    {
        $this->lesComs = new ArrayCollection();
        $this->lesIngs = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomMets(): ?string
    {
        return $this->nomMets;
    }

    public function setNomMets(string $nomMets): static
    {
        $this->nomMets = $nomMets;

        return $this;
    }

    public function getAllergies(): ?string
    {
        return $this->allergies;
    }

    public function setAllergies(string $allergies): static
    {
        $this->allergies = $allergies;

        return $this;
    }

    public function getTypeMets(): ?string
    {
        return $this->TypeMets;
    }

    public function setTypeMets(string $TypeMets): static
    {
        $this->TypeMets = $TypeMets;

        return $this;
    }

    /**
     * @return Collection<int, Commande>
     */
    public function getLesComs(): Collection
    {
        return $this->lesComs;
    }

    public function addLesCom(Commande $lesCom): static
    {
        if (!$this->lesComs->contains($lesCom)) {
            $this->lesComs->add($lesCom);
            $lesCom->addLesMet($this);
        }

        return $this;
    }

    public function removeLesCom(Commande $lesCom): static
    {
        if ($this->lesComs->removeElement($lesCom)) {
            $lesCom->removeLesMet($this);
        }

        return $this;
    }

    public function getLeType(): ?TypeMets
    {
        return $this->leType;
    }

    public function setLeType(?TypeMets $leType): static
    {
        $this->leType = $leType;

        return $this;
    }

    /**
     * @return Collection<int, Ingredient>
     */
    public function getLesIngs(): Collection
    {
        return $this->lesIngs;
    }

    public function addLesIng(Ingredient $lesIng): static
    {
        if (!$this->lesIngs->contains($lesIng)) {
            $this->lesIngs->add($lesIng);
        }

        return $this;
    }

    public function removeLesIng(Ingredient $lesIng): static
    {
        $this->lesIngs->removeElement($lesIng);

        return $this;
    }
}
