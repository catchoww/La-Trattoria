<?php

namespace App\Entity;

use App\Repository\SalleRestaurantRepository;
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
}
