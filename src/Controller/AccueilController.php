<?php

namespace App\Controller;

use App\Repository\RestaurantRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AccueilController extends AbstractController
{
    #[Route('/', name: 'app_accueil')]
    public function index(RestaurantRepository $restaurantRepository): Response
    {
        $restaurant = $restaurantRepository->findOne();

        return $this->render('accueil/index.html.twig', [
            'restaurant' => $restaurant,
        ]);
    }
}
