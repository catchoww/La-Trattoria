<?php

namespace App\Entity;

use App\Repository\EquipementRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EquipementRepository::class)]
class Equipement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nomEquip = null;

    #[ORM\Column(length: 255)]
    private ?string $marqueEquip = null;

    #[ORM\Column]
    private ?float $prixEquip = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateAchatEquip = null;

    #[ORM\Column]
    private ?int $dureeGarantieEquip = null;

    public function getId(): ?int
    {
        return $this->id;
    }


    public function getNomEquip(): ?string
    {
        return $this->nomEquip;
    }

    public function setNomEquip(string $nomEquip): static
    {
        $this->nomEquip = $nomEquip;

        return $this;
    }

    public function getMarqueEquip(): ?string
    {
        return $this->marqueEquip;
    }

    public function setMarqueEquip(string $marqueEquip): static
    {
        $this->marqueEquip = $marqueEquip;

        return $this;
    }

    public function getPrixEquip(): ?float
    {
        return $this->prixEquip;
    }

    public function setPrixEquip(float $prixEquip): static
    {
        $this->prixEquip = $prixEquip;

        return $this;
    }

    public function getDate(): ?\DateTime
    {
        return $this->dateAchatEquip;
    }

    public function setDate(\DateTime $dateAchatEquip): static
    {
        $this->date = $dateAchatEquip;

        return $this;
    }

    public function getDureeGarantieEquip(): ?int
    {
        return $this->dureeGarantieEquip;
    }

    public function setDureeGarantieEquip(int $dureeGarantieEquip): static
    {
        $this->dureeGarantieEquip = $dureeGarantieEquip;

        return $this;
    }
}
