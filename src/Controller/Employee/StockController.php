<?php

namespace App\Controller\Employee;

use App\Entity\EquipmentStock;
use App\Entity\FoodStock;
use App\Repository\StockItemRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class StockController extends AbstractController
{
    #[Route('/employee/stock', name: 'employee_stock')]
    public function index(StockItemRepository $repository): Response
    {
        $stockItems = $repository->findAll();

        $alerts = ['lowStock' => 0, 'shortDlc' => 0, 'badCondition' => 0];

        $dateThreshold = (new \DateTime())->modify('+7 days');

        foreach ($stockItems as $item) {
            if ($item instanceof FoodStock) {
                if ($item->getQuantity() < 5) {
                    $alerts['lowStock']++;
                }
                if ($item->getExpirationDate() <= $dateThreshold) {
                    $alerts['shortDlc']++;
                }
            } else if ($item instanceof EquipmentStock) {
                if ($item->getConditionState() === 'À remplacer') {
                    $alerts['badCondition']++;
                }
            }
        }

        return $this->render('employee/stock/index.html.twig', [
            'stockItems' => $stockItems,
            'alerts' => $alerts,
        ]);
    }
}
