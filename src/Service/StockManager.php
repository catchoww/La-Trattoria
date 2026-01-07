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

    public function decrementStockForOrder(Order $order): void
    {
        foreach ($order->getOrderItems() as $orderItem) {

            $menuItem = $orderItem->getMenuItem();
            $quantityOrdered = $orderItem->getQuantity();

            foreach ($menuItem->getRecipeIngredients() as $recipeIngredient) {

                $stock = $recipeIngredient->getFoodStock();

                $qtyPerUnit = $recipeIngredient->getQuantityRequired();

                $totalToRemove = $qtyPerUnit * $quantityOrdered;

                $currentStock = $stock->getQuantity();
                $stock->setQuantity($currentStock - $totalToRemove);
            }
        }

        $this->entityManager->flush();
    }
}
