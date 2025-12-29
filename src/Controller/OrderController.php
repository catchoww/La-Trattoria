<?php

namespace App\Controller;

use App\Entity\Order;
use App\Entity\OrderStatus;
use App\Form\OrderType;
use App\Repository\OrderRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/order')]
final class OrderController extends AbstractController
{
    #[Route('/', name: 'app_order')]
    public function index(
        OrderRepository $orderRepository,
        EntityManagerInterface $em
    ): Response {
        // Récupération des statuts
        $statusPrise = $em->getRepository(OrderStatus::class)
            ->findOneBy(['name' => 'Prise']);

        $statusEnPreparation = $em->getRepository(OrderStatus::class)
            ->findOneBy(['name' => 'En préparation']);

        $statusServie = $em->getRepository(OrderStatus::class)
            ->findOneBy(['name' => 'Servie']);

        // Récupération des commandes par statut
        $ordersPrise = $orderRepository->findBy(['status' => $statusPrise]);

        $ordersEnPreparation = $orderRepository->findBy(['status' => $statusEnPreparation]);

        $ordersServie = $orderRepository->findBy(['status' => $statusServie]);

        return $this->render('order/index.html.twig', [
            'ordersPrise'        => $ordersPrise,
            'ordersEnPreparation'=> $ordersEnPreparation,
            'ordersServie'       => $ordersServie,
        ]);
    }

    #[Route('/new', name: 'order_new')]
    public function new(
        Request $request,
        EntityManagerInterface $em,
    ): Response {
        $order = new Order();

        // Optionnel : statut par défaut "Prise"
        $defaultStatus = $em->getRepository(OrderStatus::class)
            ->findOneBy(['name' => 'Prise']);
        if ($defaultStatus) {
            $order->setStatus($defaultStatus);
        }

        $form = $this->createForm(OrderType::class, $order);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($order);
            $em->flush();

            $this->addFlash('success', 'Commande ajoutée avec succès.');

            // redirection vers ta page de liste des commandes
            return $this->redirectToRoute('app_order');
        }

        return $this->render('order/new.html.twig', [
            'form' => $form,
        ]);
    }
}
