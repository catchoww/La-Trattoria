<?php

namespace App\Entity;

use App\Repository\StockRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: StockRepository::class)]
class Stock
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $qteStock = null;

    /**
     * @var Collection<int, Ingredient>
     */
    #[ORM\ManyToMany(targetEntity: Ingredient::class, inversedBy: 'LesStocks')]
    private Collection $lesIngs;

    /**
     * @var Collection<int, Equipement>
     */
    #[ORM\ManyToMany(targetEntity: Equipement::class, inversedBy: 'lesStockes')]
    private Collection $lesEquip;

    public function __construct()
    {
        $this->lesIngs = new ArrayCollection();
        $this->lesEquip = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getQteStock(): ?int
    {
        return $this->qteStock;
    }

    public function setQteStock(int $qteStock): static
    {
        $this->qteStock = $qteStock;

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

    /**
     * @return Collection<int, Equipement>
     */
    public function getLesEquip(): Collection
    {
        return $this->lesEquip;
    }

    public function addLesEquip(Equipement $lesEquip): static
    {
        if (!$this->lesEquip->contains($lesEquip)) {
            $this->lesEquip->add($lesEquip);
        }

        return $this;
    }

    public function removeLesEquip(Equipement $lesEquip): static
    {
        $this->lesEquip->removeElement($lesEquip);

        return $this;
    }
}
