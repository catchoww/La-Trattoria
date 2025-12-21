<?php

namespace App\Entity;

use App\Repository\TableRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TableRepository::class)]
#[ORM\Table(name: '`table`')]
class Table
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $places = null;

    #[ORM\Column]
    private ?bool $occupied = null;

    /**
     * @var Collection<int, Order>
     */
    #[ORM\OneToMany(targetEntity: Order::class, mappedBy: 'laTable')]
    private Collection $items;

    public function __construct()
    {
        $this->items = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPlaces(): ?int
    {
        return $this->places;
    }

    public function setPlaces(int $places): static
    {
        $this->places = $places;

        return $this;
    }

    public function isOccupied(): ?bool
    {
        return $this->occupied;
    }

    public function setOccupied(bool $occupied): static
    {
        $this->occupied = $occupied;

        return $this;
    }

    /**
     * @return Collection<int, Order>
     */
    public function getItems(): Collection
    {
        return $this->items;
    }

    public function addItem(Order $item): static
    {
        if (!$this->items->contains($item)) {
            $this->items->add($item);
            $item->setLaTable($this);
        }

        return $this;
    }

    public function removeItem(Order $item): static
    {
        if ($this->items->removeElement($item)) {
            // set the owning side to null (unless already changed)
            if ($item->getLaTable() === $this) {
                $item->setLaTable(null);
            }
        }

        return $this;
    }
}
