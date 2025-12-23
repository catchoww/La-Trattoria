<?php

namespace App\Controller;

use App\Repository\StockItemRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class StockController extends AbstractController
{
    #[Route('/stock', name: 'app_stock')]
    public function index(StockItemRepository $repository): Response
    {
        $stockItems = $repository->findAll();

        return $this->render('stock/index.html.twig', [
            'stockItems' => $stockItems,
        ]);
    }
}
