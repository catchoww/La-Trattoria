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
                    <h3>La Trattoria</h3>
                    <h4>Merci pour votre réservation !</h4>
                    <p>Bonjour {$reservation->getFirstname()} {$reservation->getLastname()},</p>
                    <p>Votre réservation à <strong>La Trattoria</strong> est confirmée.</p>
                    <p>Votre code de réservation utilisable auprès de nos serveurs et sur le site est :
                        <span style='  padding:6px 12px; border-radius:4px; font-weight:bold; font-size:16px;'>
                            {$reservation->getCode()}
                        </span>
                    </p>
                    <p><strong>Date :</strong> {$reservation->getDate()->format('d/m/Y')}<br>
                    <strong>Heure :</strong> {$reservation->getTime()}<br>
                    <strong>Nombre de personnes :</strong> {$reservation->getNbPersons()}</p>
                    <p>Nous avons hâte de vous accueillir.</p>
                    <p>Au {{ restaurant.get().address }}</p>
                ");

            $mailer->send($email);

            return $this->redirectToRoute('app_accueil');
        }

        return $this->render('reservation/new.html.twig', [
            'form' => $form,
        ]);
    }

    // vue pour les employés
    #[Route('/', name: 'reservation_view')]
    public function index(
        Request $request,
        ReservationRepository $reservationRepository,
    ): Response {
        $filter = $request->query->get('filter', 'day');
        $search = $request->query->get('q');
        $selectedDate = $request->query->get('selected_date');

        // Recherche prioritaire
        if ($search) {
            $reservations = $reservationRepository->search($search);
        } else {
            switch ($filter) {
                case 'week':
                    $reservations = $reservationRepository->findThisWeek();
                    break;

                case 'all':
                    $reservations = $reservationRepository->findAll();
                    break;

                case 'passed':
                    $reservations = $reservationRepository->findAllPassed();
                    break;

                case 'pending':
                    $reservations = $reservationRepository->findAllPending();
                    break;

                case 'cancelled':
                    $reservations = $reservationRepository->findCancelled();
                    break;

                case 'date':
                    if ($selectedDate) {
                        $date = new \DateTimeImmutable($selectedDate);
                        $reservations = $reservationRepository->findByDate($date);
                    } else {
                        $reservations = [];
                    }
                    break;

                case 'day':
                default:
                    $reservations = $reservationRepository->findToday();
                    break;

                case 'month':
                    if ($selectedMonth = $request->query->get('selected_month')) {
                        [$year, $month] = explode('-', $selectedMonth);
                        $reservations = $reservationRepository->findByMonth((int) $year, (int) $month);
                    } else {
                        $reservations = [];
                    }
                    break;
            }
        }

        $count = count($reservations);

        return $this->render('reservation/index.html.twig', [
            'reservations' => $reservations,
            'filter' => $filter,
            'search' => $search,
            'selectedDate' => $selectedDate,
            'count' => $count,
            'selectedMonth' => $selectedMonth ?? null,

        ]);
    }

    // controller de changement de l'état
    #[Route('/reservation/{id}/status/{status}', name: 'reservation_change_status')]
    public function changeStatus(
        Reservation $reservation,
        string $status,
        EntityManagerInterface $em,
    ): Response {
        $allowed = ['passée', 'arrivée', 'annulée'];

        if (!in_array($status, $allowed, true)) {
            throw $this->createNotFoundException('Statut invalide');
        }

        $reservation->setStatus($status);
        $em->flush();

        return $this->redirectToRoute('reservation_view'); // ou autre page
    }
}
