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
        // -----------------------------------------------------------------------------------
        // Sert a obligé le changement de mot de passe avant d'accéder à une page si connecté
        $user = $this->getUser();

        if ($user && $user->isMustChangePassword()) {
            return $this->redirectToRoute('app_change_password');
        }
        // -----------------------------------------------------------------------------------

        $restaurant = $restaurantRepository->findOne();

        return $this->render('accueil/index.html.twig', [
            'restaurant' => $restaurant,
        ]);
    }
}
