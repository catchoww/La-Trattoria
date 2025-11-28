<?php

namespace App\Entity;

use App\Repository\MetsRepository;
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
}
