<?php

namespace App\Service;

use App\Entity\Reservation;
use App\Repository\ReservationRepository;
use App\Repository\RestaurantRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class ReservationUpdateManager
{
    public function __construct(
        private ReservationRepository $reservationRepository,
        private RestaurantRepository $restaurantRepository,
        private EntityManagerInterface $em,
        private MailerInterface $mailer,
    ) {
    }

    public function updateReservation(Reservation $reservation): array
    {
        $restaurant = $this->restaurantRepository->findOneBy([]);

        $allowedHours = ['12:00', '13:00', '14:00', '19:00', '20:00', '21:00', '22:00'];
        if (!in_array($reservation->getTime(), $allowedHours, true)) {
            return ['error' => 'Créneau horaire invalide.'];
        }

        $alreadyBooked = $this->reservationRepository->countPersonsAtDateTime(
            $reservation->getDate(),
            $reservation->getTime(),
            $reservation->getId()
        );

        if ($alreadyBooked + $reservation->getNbPersons() > $restaurant->getCapacity()) {
            return ['error' => 'Ce créneau est complet.'];
        }

        $this->em->flush();

        $email = (new Email())
        ->from('contact@latrattoria.fr')
        ->to($reservation->getEmail())
        ->subject('Votre réservation a été modifiée')
        ->embedFromPath('images/logo.png', 'logo_img')
        ->html("
                        <div style='margin-bottom: 20px;'>
                            <img src='cid:logo_img' alt='La Trattoria' style='width: 150px; height: auto;'>
                        </div>
                        <h4>Votre réservation a été mise à jour</h4>
                        <p>Bonjour {$reservation->getFirstname()} {$reservation->getLastname()},</p>
                        <p>Votre réservation a été modifiée avec succès.</p>
                        <p>
                            <strong>Code unique :</strong> {$reservation->getCode()}<br>
                            <strong>Date :</strong> {$reservation->getDate()->format('d/m/Y')}<br>
                            <strong>Heure :</strong> {$reservation->getTime()}<br>
                            <strong>Nombre de personnes :</strong> {$reservation->getNbPersons()}
                        </p>
                        <p>Adresse : {$restaurant->getAddress()}</p>
                        <p>Contact : {$restaurant->getPhone()}</p>
                      ");

        $this->mailer->send($email);

        return ['success' => true];
    }
}
