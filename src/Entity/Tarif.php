<?php

namespace App\Entity;

use App\Repository\TarifRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TarifRepository::class)]
class Tarif
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?float $prixTarif = null;

    #[ORM\Column]
    private ?int $idResto = null;

    #[ORM\Column]
    private ?int $idMets = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPrixTarif(): ?float
    {
        return $this->prixTarif;
    }

    public function setPrixTarif(float $prixTarif): static
    {
        $this->prixTarif = $prixTarif;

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

    public function getIdMets(): ?int
    {
        return $this->idMets;
    }

    public function setIdMets(int $idMets): static
    {
        $this->idMets = $idMets;

        return $this;
    }
}
