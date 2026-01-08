<?php

namespace App\Entity;

use App\Repository\EquipmentStockRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EquipmentStockRepository::class)]
class EquipmentStock extends StockItem
{
    #[ORM\Column(length: 50, nullable: true)]
    private ?string $conditionState = null;

    public function getConditionState(): ?string
    {
        return $this->conditionState;
    }

    public function setConditionState(?string $conditionState): static
    {
        $this->conditionState = $conditionState;

        return $this;
    }
}
