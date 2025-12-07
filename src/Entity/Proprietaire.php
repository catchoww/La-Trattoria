<?php

namespace App\Entity;

use App\Repository\ProprietaireRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProprietaireRepository::class)]
class Proprietaire extends Personne
{
    #[ORM\Column(length: 15)]
    private ?string $codeSecu = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateNais = null;

    /**
     * @var Collection<int, Restaurant>
     */
    #[ORM\OneToMany(targetEntity: Restaurant::class, mappedBy: 'proprio')]
    private Collection $resto;

    public function __construct()
    {
        $this->resto = new ArrayCollection();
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

    /**
     * @return Collection<int, Restaurant>
     */
    public function getResto(): Collection
    {
        return $this->resto;
    }

    public function addResto(Restaurant $resto): static
    {
        if (!$this->resto->contains($resto)) {
            $this->resto->add($resto);
            $resto->setProprio($this);
        }

        return $this;
    }

    public function removeResto(Restaurant $resto): static
    {
        if ($this->resto->removeElement($resto)) {
            // set the owning side to null (unless already changed)
            if ($resto->getProprio() === $this) {
                $resto->setProprio(null);
            }
        }

        return $this;
    }
}
