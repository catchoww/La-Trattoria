<?php

namespace App\Controller;

use App\Repository\TableRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TableController extends AbstractController
{
    #[Route('/employee/table', name: 'app_table')]
    public function index(TableRepository $tableRepository): Response
    {
        $tables = $tableRepository->findAll();

        return $this->render('table/index.html.twig', [
            'tables' => $tables,
        ]);
    }
}
