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
    #[Route('/', name: 'order_index')]
    public function index(
        OrderRepository $orderRepository,
        EntityManagerInterface $em
    ): Response {
        $statusPrise = $em->getRepository(OrderStatus::class)->findOneBy(['name' => 'Prise']);
        $statusEnPreparation = $em->getRepository(OrderStatus::class)->findOneBy(['name' => 'En préparation']);
        $statusServie = $em->getRepository(OrderStatus::class)->findOneBy(['name' => 'Servie']);

        return $this->render('order/index.html.twig', [
            'ordersPrise'        => $orderRepository->findBy(['status' => $statusPrise]),
            'ordersEnPreparation'=> $orderRepository->findBy(['status' => $statusEnPreparation]),
            'ordersServie'       => $orderRepository->findBy(['status' => $statusServie]),
        ]);
    }

    #[Route('/new', name: 'order_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $order = new Order();

        $defaultStatus = $em->getRepository(OrderStatus::class)->findOneBy(['name' => 'Prise']);
        if ($defaultStatus) {
            $order->setStatus($defaultStatus);
        }

        $form = $this->createForm(OrderType::class, $order);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($order);
            $em->flush();

            $this->addFlash('success', 'Commande ajoutée avec succès.');
            return $this->redirectToRoute('order_index');
        }

        return $this->render('order/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'order_edit')]
    public function edit(Request $request, Order $order, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(OrderType::class, $order);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Commande modifiée avec succès.');
            return $this->redirectToRoute('order_index');
        }

        return $this->render('order/edit.html.twig', [
            'order' => $order,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'order_delete', methods: ['POST'])]
    public function delete(Request $request, Order $order, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$order->getId(), $request->request->get('_token'))) {
            $em->remove($order);
            $em->flush();
            $this->addFlash('success', 'Commande supprimée.');
        }

        return $this->redirectToRoute('order_index');
    }
}
