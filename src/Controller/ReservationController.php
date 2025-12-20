<?php

namespace App\Controller;

use App\Entity\Reservation;
use App\Form\ReservationType;
use App\Repository\ReservationRepository;
use App\Repository\RestaurantRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/reservation')]
final class ReservationController extends AbstractController
{
    #[Route('/new', name: 'reservation_new')]
    public function new(
        Request $request,
        ReservationRepository $reservationRepository,
        RestaurantRepository $restaurantRepository,
        EntityManagerInterface $em,
    ): Response {
        $restaurant = $restaurantRepository->findOneBy([]);

        $reservation = new Reservation();
        $reservation->setRestaurant($restaurant);

        $form = $this->createForm(ReservationType::class, $reservation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $hour = (int) $reservation->getTime()->format('H');
            $allowedHours = [12, 13, 14, 19, 20, 21, 22];

            if (!in_array($hour, $allowedHours, true)) {
                $this->addFlash('danger', 'Créneau horaire invalide.');

                return $this->redirectToRoute('reservation_new');
            }

            if ($reservationRepository->existsForEmailAtDateTime(
                $reservation->getEmail(),
                $reservation->getDate(),
                $reservation->getTime()
            )) {
                $this->addFlash('danger', 'Vous avez déjà une réservation à ce créneau.');

                return $this->redirectToRoute('reservation_new');
            }

            $alreadyBooked = $reservationRepository->countPersonsAtDateTime(
                $restaurant,
                $reservation->getDate(),
                $reservation->getTime()
            );

            if ($alreadyBooked + $reservation->getNbPersons() > $restaurant->getCapacity()) {
                $this->addFlash('danger', 'Capacité du restaurant dépassée.');

                return $this->redirectToRoute('reservation_new');
            }

            $em->persist($reservation);
            $em->flush();

            $this->addFlash('success', 'Réservation confirmée 🎉');

            return $this->redirectToRoute('app_accueil');
        }

        return $this->render('reservation/new.html.twig', [
            'form' => $form,
        ]);
    }
}
