<?php

namespace App\Service;

use App\Entity\Order;
use Doctrine\ORM\EntityManagerInterface;

class StockManager
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function updateStock(Order $order, bool $add): void
    {
        $factor = $add ? 1 : -1;
        foreach ($order->getOrderItems() as $orderItem) {
            $menuItem = $orderItem->getMenuItem();
            $quantityOrdered = $orderItem->getQuantity();
            foreach ($menuItem->getRecipeIngredients() as $recipeIngredient) {
                $stock = $recipeIngredient->getFoodStock();
                $qtyPerUnit = $recipeIngredient->getQuantityRequired();
                $totalUpdate = $qtyPerUnit * $quantityOrdered * $factor;

                $currentStock = $stock->getQuantity();
                $stock->setQuantity($currentStock + $totalUpdate);
            }
        }
        $this->entityManager->flush();
    }
}
