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

    #[ORM\Column]
    private ?\DateTime $jourPrep = null;

    #[ORM\ManyToOne(inversedBy: 'commandes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Tables $tableAServir = null;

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

    public function getJourPrep(): ?\DateTime
    {
        return $this->jourPrep;
    }

    public function setJourPrep(\DateTime $jourPrep): static
    {
        $this->jourPrep = $jourPrep;

        return $this;
    }

    public function getTableAServir(): ?Tables
    {
        return $this->tableAServir;
    }

    public function setTableAServir(?Tables $tableAServir): static
    {
        $this->tableAServir = $tableAServir;

        return $this;
    }
}    