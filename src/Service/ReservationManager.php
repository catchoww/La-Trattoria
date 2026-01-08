<?php

namespace App\Service;

use App\Entity\Reservation;
use App\Repository\ReservationRepository;
use App\Repository\RestaurantRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class ReservationManager
{
    public function __construct(
        private ReservationRepository $reservationRepository,
        private RestaurantRepository $restaurantRepository,
        private EntityManagerInterface $em,
        private MailerInterface $mailer,
    ) {
    }

    public function createReservation(Reservation $reservation): array
    {
        $restaurant = $this->restaurantRepository->findOneBy([]);

        // contrôle des heures autorisées
        $allowedHours = ['12:00', '13:00', '14:00', '19:00', '20:00', '21:00', '22:00'];
        if (!in_array($reservation->getTime(), $allowedHours, true)) {
            return ['error' => 'Créneau horaire invalide.'];
        }

        if ($this->reservationRepository->existsForEmailAtDateTime(
            $reservation->getEmail(),
            $reservation->getDate(),
            $reservation->getTime()
        )) {
            return ['error' => 'Vous avez déjà une réservation à ce créneau.'];
        }

        $alreadyBooked = $this->reservationRepository->countPersonsAtDateTime(
            $reservation->getDate(),
            $reservation->getTime()
        );

        if ($alreadyBooked + $reservation->getNbPersons() > $restaurant->getCapacity()) {
            return ['error' => 'Nous sommes désolés, cependant nous semblons être victimes de notre succès pour cet horaire.'];
        }
        $restau = $restaurant->getAddress();
        $reservation->setRestaurant($restaurant);
        $this->em->persist($reservation);
        $this->em->flush();

        $email = (new Email())
            ->from('contact@latrattoria.fr')
            ->to($reservation->getEmail())
            ->subject('Confirmation de votre réservation')
            ->embedFromPath('images/logo.png', 'logo_img')
            ->html("
                <div style='margin-bottom: 20px;'>
                    <img src='cid:logo_img' alt='La Trattoria' style='width: 150px; height: auto;'>
                </div>
                <h4>Merci pour votre réservation !</h4>
                <p>Bonjour {$reservation->getFirstname()} {$reservation->getLastname()},</p>
                <p>Votre réservation est confirmée.</p>
                <p>
                    <strong>Votre code unique :</strong> {$reservation->getCode()}</strong><br>
                    <strong>Date :</strong> {$reservation->getDate()->format('d/m/Y')}<br>
                    <strong>Heure :</strong> {$reservation->getTime()}<br>
                    <strong>Nombre de personnes :</strong> {$reservation->getNbPersons()}
                </p>
                <p>Au {$restau}</p>
                <p>Contact : {$restaurant->getPhone()}</p>
            ");

        $this->mailer->send($email);

        return ['success' => true];
    }
}
