<?php

namespace App\Entity;

use App\Repository\ServeurRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ServeurRepository::class)]
class Serveur extends Personne
{
    #[ORM\Column]
    private ?int $matricule = null;

    #[ORM\Column(length: 15)]
    private ?string $codeSecu = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateNais = null;

    #[ORM\OneToOne(mappedBy: 'serveur', cascade: ['persist', 'remove'])]
    private ?ContratEmbauche $contratEmbauche = null;

    #[ORM\ManyToOne(inversedBy: 'serveurs')]
    private ?SalleRestaurant $salle = null;

    public function getMatricule(): ?int
    {
        return $this->matricule;
    }

    public function setMatricule(int $matricule): static
    {
        $this->matricule = $matricule;
        return $this;
    }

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

    public function getContratEmbauche(): ?ContratEmbauche
    {
        return $this->contratEmbauche;
    }

    public function setContratEmbauche(?ContratEmbauche $contratEmbauche): static
    {
        // synchronisation côté inverse
        if ($contratEmbauche !== null && $contratEmbauche->getServeur() !== $this) {
            $contratEmbauche->setServeur($this);
        }

        $this->contratEmbauche = $contratEmbauche;
        return $this;
    }

    public function getSalle(): ?SalleRestaurant
    {
        return $this->salle;
    }

    public function setSalle(?SalleRestaurant $salle): static
    {
        $this->salle = $salle;

        return $this;
    }
}
