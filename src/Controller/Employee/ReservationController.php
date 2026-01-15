<?php

namespace App\Controller\Employee;

use App\Entity\Reservation;
use App\Form\ReservationType;
use App\Repository\ReservationRepository;
use App\Service\ReservationManager;
use App\Service\ReservationUpdateManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/employee/reservation')]
final class ReservationController extends AbstractController
{
    #[Route('/new', name: 'employee_reservation_new')]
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
            } else {
                $this->addFlash('success', 'Réservation créée avec succès !');

                return $this->redirectToRoute('employee_reservation_view');
            }
        }

        return $this->render('employee/reservation/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/', name: 'employee_reservation_view')]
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

        return $this->render('employee/reservation/index.html.twig', [
            'reservations' => $reservations,
            'filter' => $filter,
            'search' => $search,
            'selectedDate' => $selectedDate,
            'count' => $count,
            'selectedMonth' => $selectedMonth ?? null,
        ]);
    }

    // controller de changement de l'état
    #[Route('/reservation/{id}/status/{status}', name: 'employee_reservation_change_status')]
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

        return $this->redirectToRoute('employee_reservation_view');
    }


    // route pour update les réservations
    #[Route('/update/{id}', name: 'employee_reservation_update')]
    public function update(
        Reservation $reservation,
        Request $request,
        ReservationUpdateManager $editManager,
    ): Response {
        $form = $this->createForm(ReservationType::class, $reservation, ['is_edit' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $result = $editManager->updateReservation($reservation);

            if (isset($result['error'])) {
                $this->addFlash('danger', $result['error']);
            } else {
                $this->addFlash('success', 'La réservation a été mise à jour.');

                return $this->redirectToRoute('employee_reservation_view');
            }
        }

        return $this->render('employee/reservation/update.html.twig',
            [
                'form' => $form->createView(),
                'reservation' => $reservation,
            ]);
    }
}
