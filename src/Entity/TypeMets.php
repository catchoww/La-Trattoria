<?php

namespace App\Entity;

use App\Repository\TypeMetsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TypeMetsRepository::class)]
class TypeMets
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 6)]
    private ?string $Entree = null;

    #[ORM\Column(length: 4)]
    private ?string $Plat = null;

    #[ORM\Column(length: 8)]
    private ?string $Frommage = null;

    #[ORM\Column(length: 7)]
    private ?string $Dessert = null;

    #[ORM\Column(length: 7)]
    private ?string $Boisson = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEntree(): ?string
    {
        return $this->Entree;
    }

    public function setEntree(string $Entree): static
    {
        $this->Entree = $Entree;

        return $this;
    }

    public function getPlat(): ?string
    {
        return $this->Plat;
    }

    public function setPlat(string $Plat): static
    {
        $this->Plat = $Plat;

        return $this;
    }

    public function getFrommage(): ?string
    {
        return $this->Frommage;
    }

    public function setFrommage(string $Frommage): static
    {
        $this->Frommage = $Frommage;

        return $this;
    }

    public function getDessert(): ?string
    {
        return $this->Dessert;
    }

    public function setDessert(string $Dessert): static
    {
        $this->Dessert = $Dessert;

        return $this;
    }

    public function getBoisson(): ?string
    {
        return $this->Boisson;
    }

    public function setBoisson(string $Boisson): static
    {
        $this->Boisson = $Boisson;

        return $this;
    }
}
