<?php

namespace App\Entity;

use App\Repository\IngredientRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: IngredientRepository::class)]
class Ingredient
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nomIng = null;

    /**
     * @var Collection<int, Mets>
     */
    #[ORM\ManyToMany(targetEntity: Mets::class, mappedBy: 'lesIngs')]
    private Collection $LesMets;

    /**
     * @var Collection<int, Stock>
     */
    #[ORM\ManyToMany(targetEntity: Stock::class, mappedBy: 'lesIngs')]
    private Collection $LesStocks;

    public function __construct()
    {
        $this->LesMets = new ArrayCollection();
        $this->LesStocks = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomIng(): ?string
    {
        return $this->nomIng;
    }

    public function setNomIng(string $nomIng): static
    {
        $this->nomIng = $nomIng;

        return $this;
    }

    /**
     * @return Collection<int, Mets>
     */
    public function getLesMets(): Collection
    {
        return $this->LesMets;
    }

    public function addLesMet(Mets $lesMet): static
    {
        if (!$this->LesMets->contains($lesMet)) {
            $this->LesMets->add($lesMet);
            $lesMet->addLesIng($this);
        }

        return $this;
    }

    public function removeLesMet(Mets $lesMet): static
    {
        if ($this->LesMets->removeElement($lesMet)) {
            $lesMet->removeLesIng($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Stock>
     */
    public function getLesStocks(): Collection
    {
        return $this->LesStocks;
    }

    public function addLesStock(Stock $lesStock): static
    {
        if (!$this->LesStocks->contains($lesStock)) {
            $this->LesStocks->add($lesStock);
            $lesStock->addLesIng($this);
        }

        return $this;
    }

    public function removeLesStock(Stock $lesStock): static
    {
        if ($this->LesStocks->removeElement($lesStock)) {
            $lesStock->removeLesIng($this);
        }

        return $this;
    }
}
