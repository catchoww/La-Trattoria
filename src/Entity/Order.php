<?php

namespace App\Entity;

use App\Repository\OrderRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OrderRepository::class)]
#[ORM\Table(name: '`order`')]
class Order
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'items')]
    private ?Table $laTable = null;

    /**
     * @var Collection<int, MenuItem>
     */
    #[ORM\ManyToMany(targetEntity: MenuItem::class, inversedBy: 'orders')]
    #[ORM\JoinTable(name: 'order_menu_item')]
    private Collection $menu_item;

    #[ORM\ManyToOne(inversedBy: 'orders')]
    #[ORM\JoinColumn(nullable: false)]
    private ?OrderStatus $status = null;

    public function __construct()
    {
        $this->menu_item = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLaTable(): ?Table
    {
        return $this->laTable;
    }

    public function setLaTable(?Table $laTable): static
    {
        $this->laTable = $laTable;

        return $this;
    }

    /**
     * @return Collection<int, MenuItem>
     */
    public function getMenuItem(): Collection
    {
        return $this->menu_item;
    }

    public function addMenuItem(MenuItem $menu_item): static
    {
        if (!$this->menu_item->contains($menu_item)) {
            $this->menu_item->add($menu_item);
        }

        return $this;
    }

    public function removeMenuItem(MenuItem $menu_item): static
    {
        $this->menu_item->removeElement($menu_item);

        return $this;
    }

    public function getStatus(): ?orderStatus
    {
        return $this->status;
    }

    public function setStatus(?orderStatus $status): static
    {
        $this->status = $status;

        return $this;
    }
}
