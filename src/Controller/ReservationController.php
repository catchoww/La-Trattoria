<?php

namespace App\Controller;

use App\Entity\Reservation;
use App\Form\ReservationType;
use App\Service\ReservationManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/reservation')]
final class ReservationController extends AbstractController
{
    #[Route('/new', name: 'reservation_new')]
    public function new(
        Request $request,
        ReservationManager $reservationManager,
    ): Response {
        $reservation = new Reservation();

        $form = $this->createForm(ReservationType::class, $reservation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $result = $reservationManager->createReservation($reservation);

            if (isset($result['error'])) {
                $this->addFlash('danger', $result['error']);

                return $this->redirectToRoute('reservation_new');
            }

            $this->addFlash('success', 'Réservation confirmée !');

            return $this->redirectToRoute('app_accueil');
        }

        return $this->render('reservation/new.html.twig', [
            'form' => $form,
        ]);
    }
}
