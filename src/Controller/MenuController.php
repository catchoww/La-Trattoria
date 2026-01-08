<?php

namespace App\Controller;

use App\Repository\MenuCategoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MenuController extends AbstractController
{
    #[Route('/menu', name: 'app_menu')]
    public function index(MenuCategoryRepository $menuCategoryRepository): Response
    {
        $categories = $menuCategoryRepository->findAll();


        return $this->render('menu/index.html.twig', [
            'categories' => $categories,
        ]);
    }
}
