<?php

namespace App\Entity;

use App\Repository\ProprietaireRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProprietaireRepository::class)]
class Proprietaire extends Personne
{
    #[ORM\Column(length: 15)]
    private ?string $codeSecu = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateNais = null;

    public function getCodeSecu(): ?string
    {
        return $this->codeSecu;
    }

    public function setCodeSecu(string $codeSecu): static
    {
        $this->codeSecu = $codeSecu;
        return $this;
    }

    public function getDateNais(): ?\DateTimeInterface
    {
        return $this->dateNais;
    }

    public function setDateNais(\DateTimeInterface $dateNais): static
    {
        $this->dateNais = $dateNais;
        return $this;
    }
}
