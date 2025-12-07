<?php

namespace App\Entity;

use App\Repository\RestaurantRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RestaurantRepository::class)]
class Restaurant
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(nullable: true)]
    private ?int $nbEtoile = null;

    #[ORM\Column(nullable: true)]
    private ?int $idPersProprio = null;

    #[ORM\Column]
    private ?int $idSalleResto = null;

    #[ORM\OneToOne(inversedBy: 'leResto', cascade: ['persist', 'remove'])]
    private ?SalleRestaurant $laSalleR = null;

    #[ORM\ManyToOne(inversedBy: 'resto')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Proprietaire $proprio = null;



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

    public function getNbEtoile(): ?int
    {
        return $this->nbEtoile;
    }

    public function setNbEtoile(?int $nbEtoile): static
    {
        $this->nbEtoile = $nbEtoile;

        return $this;
    }

    public function getIdPersProprio(): ?int
    {
        return $this->idPersProprio;
    }

    public function setIdPersProprio(?int $idPersProprio): static
    {
        $this->idPersProprio = $idPersProprio;

        return $this;
    }

    public function getIdSalleResto(): ?int
    {
        return $this->idSalleResto;
    }

    public function setIdSalleResto(int $idSalleResto): static
    {
        $this->idSalleResto = $idSalleResto;

        return $this;
    }

    public function getLaSalleR(): ?SalleRestaurant
    {
        return $this->laSalleR;
    }

    public function setLaSalleR(?SalleRestaurant $laSalleR): static
    {
        $this->laSalleR = $laSalleR;

        return $this;
    }

    public function getProprio(): ?Proprietaire
    {
        return $this->proprio;
    }

    public function setProprio(?Proprietaire $proprio): static
    {
        $this->proprio = $proprio;

        return $this;
    }
}
