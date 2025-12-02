<?php

namespace App\Entity;

use App\Repository\CommandeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CommandeRepository::class)]
class Commande
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * @var Collection<int, Mets>
     */
    #[ORM\ManyToMany(targetEntity: Mets::class, inversedBy: 'lesComs')]
    private Collection $lesMets;

    public function __construct()
    {
        $this->lesMets = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return Collection<int, Mets>
     */
    public function getLesMets(): Collection
    {
        return $this->lesMets;
    }

    public function addLesMet(Mets $lesMet): static
    {
        if (!$this->lesMets->contains($lesMet)) {
            $this->lesMets->add($lesMet);
        }

        return $this;
    }

    public function removeLesMet(Mets $lesMet): static
    {
        $this->lesMets->removeElement($lesMet);

        return $this;
    }
}    