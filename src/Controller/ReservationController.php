<?php

namespace App\Controller;

use App\Entity\Reservation;
use App\Form\ReservationType;
use App\Repository\ReservationRepository;
use App\Repository\RestaurantRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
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
        MailerInterface $mailer,
    ): Response {
        $restaurant = $restaurantRepository->findOneBy([]);

        $reservation = new Reservation();
        $reservation->setRestaurant($restaurant);

        $form = $this->createForm(ReservationType::class, $reservation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $time = $reservation->getTime();

            // contrôle des heures autorisées
            $allowedHours = ['12:00', '13:00', '14:00', '19:00', '20:00', '21:00', '22:00'];
            if (!in_array($time, $allowedHours, true)) {
                $this->addFlash('danger', 'Créneau horaire invalide.');

                return $this->redirectToRoute('reservation_new');
            }

            if ($reservationRepository->existsForEmailAtDateTime(
                $reservation->getEmail(),
                $reservation->getDate(),
                $time
            )) {
                $this->addFlash('danger', 'Vous avez déjà une réservation à ce créneau.');

                return $this->redirectToRoute('reservation_new');
            }

            $alreadyBooked = $reservationRepository->countPersonsAtDateTime(
                $reservation->getDate(),
                $time
            );

            if ($alreadyBooked + $reservation->getNbPersons() > $restaurant->getCapacity()) {
                $this->addFlash('danger', 'Nous sommes désolés, cependant nous semblons être victimes de notre succès pour cet horaire. Vous pouvez en essayer un ultérieurement où prenez directement contact avec nos serveurs via téléphone');

                return $this->redirectToRoute('reservation_new');
            }

            $em->persist($reservation);
            $em->flush();

            $this->addFlash('success', 'Réservation confirmée !');
            $email = (new Email())
                ->from('contact@latrattoria.fr')
                ->to($reservation->getEmail())
                ->subject('Confirmation de votre réservation')
                ->html("
                    <h2>Merci pour votre réservation !</h2>
                    <p>Bonjour {$reservation->getFirstname()},</p>
                    <p>Votre réservation à <strong>La Trattoria</strong> est confirmée.</p>
                    <p><strong>Date :</strong> {$reservation->getDate()->format('d/m/Y')}<br>
                    <strong>Heure :</strong> {$reservation->getTime()}<br>
                    <strong>Nombre de personnes :</strong> {$reservation->getNbPersons()}</p>
                    <p>Nous avons hâte de vous accueillir.</p>
                ");

            $mailer->send($email);

            return $this->redirectToRoute('app_accueil');
        }

        return $this->render('reservation/new.html.twig', [
            'form' => $form,
        ]);
    }

    // liste des réservations passées
    #[Route('/passed', name: 'reservation_passed')]
    public function passed(
        ReservationRepository $reservationRepository,
    ): Response {
        $reservations = $reservationRepository->findAllPassed();

        return $this->render('reservation/passed.html.twig', [
            'reservations' => $reservations,
        ]);
    }

    // liste des réservations à prévoir
    #[Route('/pending', name: 'reservation_pending')]
    public function pending(
        ReservationRepository $reservationRepository,
    ): Response {
        $reservations = $reservationRepository->findAllPending();

        return $this->render('reservation/pending.html.twig', [
            'reservations' => $reservations,
        ]);
    }


    // liste de la totalité des réservations
    #[Route('/all', name: 'reservation_all')]
    public function all(
        ReservationRepository $reservationRepository,
    ): Response {
        $reservations = $reservationRepository->findAll();

        return $this->render('reservation/pending.html.twig', [
            'reservations' => $reservations,
        ]);
    }

}
