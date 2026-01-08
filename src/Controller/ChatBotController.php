<?php

namespace App\Controller;

use App\Repository\ReservationRepository;
use App\Repository\RestaurantRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class ChatBotController extends AbstractController
{
    #[Route('/chatbot', name: 'chatbot', methods: ['POST'])]
    public function chatBot(Request $request, ReservationRepository $reserv, RestaurantRepository $restaurantRepo): JsonResponse
    {
        $message = strtolower($request->request->get('message'));

        if (str_contains($message, 'perdu') && str_contains($message, 'code')) {
            return new JsonResponse(['reply' => 'en cas de perte de code, nous vous conseillons de prendre contact avec le restaurant']);
        }

        if (str_contains($message, 'place')) {
            preg_match('/(\d{2}[\/\-]\d{2}[\/\-]\d{4})/', $message, $dateMatch);
            preg_match('/\b(1[0-9]|2[0-2])h\b/', $message, $timeMatch);

            if (!$dateMatch || !$timeMatch) {
                return new JsonResponse([
                    'reply' => 'Pouvez-vous préciser la date et l’heure ?',
                ]);
            }

            $date = str_replace('/', '-', $dateMatch[1]);
            $hour = $timeMatch[1];
            $time = $hour.':00';

            $dateTime = new \DateTime("$date $time");

            $restaurant = $restaurantRepo->findOneBy([]);
            $capacity = $restaurant ? $restaurant->getCapacity() : 60;

            $reserved = $reserv->countPersonsAtDateTime(
                new \DateTime($date),
                $time
            );

            $remaining = max(0, $capacity - $reserved);

            return new JsonResponse([
                'reply' => sprintf(
                    'Il reste <strong>%d places</strong> le %s à %s.',
                    $remaining,
                    $dateTime->format('d/m/Y'),
                    $time
                ),
            ]);
        }

        if ((str_contains($message, 'informations') && str_contains($message, 'reservation'))
            || (str_contains($message, 'informations') && str_contains($message, 'réservation'))) {
            return new JsonResponse(['reply' => 'si vous recherchez des informations quant à vos réservations, envoyez votre code ou prenez contact avec le restarant']);
        }

        if (str_contains($message, 'menu')) {
            return new JsonResponse(['reply' => 'Vous pouvez consulter notre menu ici : <a href="/menu/" class="fw-bold text-white">Menu</a>']);
        }

        if (str_contains($message, 'réserver') || str_contains($message, 'reservation')) {
            return new JsonResponse(['reply' => 'Pour réserver une table, cliquez sur <a href="/reservation/new" class="fw-bold text-white">Réservation</a>,
                                                 Pour voir votre réservation, envoyez-moi votre code']);
        }

        if (str_contains($message, 'bonjour') || str_contains($message, 'salut')) {
            return new JsonResponse(['reply' => 'Bonjour ! Si vous me fournissez un code de réservation, je pourrai vous renvoyer les informations liées.']);
        }

        if (preg_match('/[A-Z0-9]{6}/', strtoupper($message), $matches)) {
            $code = $matches[0];
            $reservation = $reserv->findOneBy(['code' => $code]);

            if ($reservation) {
                return new JsonResponse([
                    'reply' => sprintf(
                        "Voici les informations sur votre prochaine réservation %s :\n- Nom : %s\n- Date : %s\n- Heure : %s\n- Nombre de personnes : %d",
                        $reservation->getCode(),
                        $reservation->getFirstname().' '.$reservation->getLastname(),
                        $reservation->getDate()->format('d/m/Y H:i'),
                        $reservation->getTime(),
                        $reservation->getNbPersons()
                    ),
                ]);
            } else {
                return new JsonResponse(['reply' => "Je n’ai trouvé aucune réservation avec le code $code. Veillez à donner le code en premier."]);
            }
        }

        return new JsonResponse([
            'reply' => 'Je ne suis pas sûr de comprendre. Vous pouvez me demander le menu, une réservation, ou me donner un code de réservation. Je sais également aviser les problèmes',
        ]);
    }
}
