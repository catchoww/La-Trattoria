<?php

namespace App\Controller;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Entity\OrderStatus;
use App\Form\OrderType;
use App\Repository\MenuItemRepository;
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
        EntityManagerInterface $em,
    ): Response {
        $statusPrise = $em->getRepository(OrderStatus::class)->findOneBy(['name' => 'Prise']);
        $statusEnPreparation = $em->getRepository(OrderStatus::class)->findOneBy(['name' => 'En préparation']);
        $statusServie = $em->getRepository(OrderStatus::class)->findOneBy(['name' => 'Servie']);

        return $this->render('order/index.html.twig', [
            'ordersPrise' => $orderRepository->findBy(['status' => $statusPrise]),
            'ordersEnPreparation' => $orderRepository->findBy(['status' => $statusEnPreparation]),
            'ordersServie' => $orderRepository->findBy(['status' => $statusServie]),
        ]);
    }

    #[Route('/new', name: 'order_new', methods: ['GET', 'POST'])]
    public function new(Request $request, MenuItemRepository $menuItemRepository, EntityManagerInterface $entityManager): Response
    {
        $order = new Order();
        $form = $this->createForm(OrderType::class, $order);
        $form->handleRequest($request);

        $items = $menuItemRepository->findBy([], ['name' => 'ASC']);
        $menuByCat = [
            'Entrées' => [],
            'Plats' => [],
            'Desserts' => [],
            'Boissons' => [],
        ];

        foreach ($items as $item) {
            $catId = $item->getMenuCategory()->getId();
            switch ($catId) {
                case 1: $menuByCat['Entrées'][] = $item;
                    break;
                case 2: $menuByCat['Plats'][] = $item;
                    break;
                case 3: $menuByCat['Desserts'][] = $item;
                    break;
                case 4: $menuByCat['Boissons'][] = $item;
                    break;
            }
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $quantities = $request->request->all('qte');

            $hasItems = false;
            foreach ($quantities as $itemId => $qty) {
                $qty = (int) $qty;
                if ($qty > 0) {
                    $menuItem = $menuItemRepository->find($itemId);
                    if ($menuItem) {
                        $orderItem = new OrderItem();
                        $orderItem->setMenuItem($menuItem);
                        $orderItem->setQuantite($qty);

                        $order->addOrderItem($orderItem);
                        $hasItems = true;
                    }
                }
            }

            if (!$hasItems) {
                $this->addFlash('error', 'Veuillez sélectionner au moins un article.');
            } else {
                $entityManager->persist($order);
                $entityManager->flush();

                $this->addFlash('success', 'Commande créée avec succès !');

                return $this->redirectToRoute('order_index');
            }
        }

        return $this->render('order/new.html.twig', [
            'order' => $order,
            'form' => $form->createView(),
            'menuByCat' => $menuByCat,
        ]);
    }

    #[Route('/{id}/edit', name: 'order_edit')]
    public function edit(Request $request, Order $order, MenuItemRepository $menuItemRepository, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(OrderType::class, $order);
        $form->handleRequest($request);

        $items = $menuItemRepository->findBy([], ['name' => 'ASC']);
        $menuByCat = [
            'Entrées' => [],
            'Plats' => [],
            'Desserts' => [],
            'Boissons' => [],
        ];

        foreach ($items as $item) {
            $catId = $item->getMenuCategory()->getId();
            switch ($catId) {
                case 1: $menuByCat['Entrées'][] = $item;
                    break;
                case 2: $menuByCat['Plats'][] = $item;
                    break;
                case 3: $menuByCat['Desserts'][] = $item;
                    break;
                case 4: $menuByCat['Boissons'][] = $item;
                    break;
            }
        }

        $form = $this->createForm(OrderType::class, $order);
        $form->handleRequest($request);

        $currentQuantities = [];
        foreach ($order->getOrderItems() as $orderItem) {
            $currentQuantities[$orderItem->getMenuItem()->getId()] = $orderItem->getQuantite();
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $quantities = $request->request->all('qte');

            foreach ($quantities as $itemId => $qty) {
                $qty = (int) $qty;
                $itemId = (int) $itemId;

                $existingItem = null;
                foreach ($order->getOrderItems() as $oi) {
                    if ($oi->getMenuItem()->getId() === $itemId) {
                        $existingItem = $oi;
                        break;
                    }
                }

                if ($existingItem) {
                    if ($qty > 0) {
                        $existingItem->setQuantite($qty);
                    } else {
                        $order->removeOrderItem($existingItem);
                        $entityManager->remove($existingItem);
                    }
                } elseif ($qty > 0) {
                    $menuItem = $menuItemRepository->find($itemId);
                    if ($menuItem) {
                        $orderItem = new OrderItem();
                        $orderItem->setMenuItem($menuItem);
                        $orderItem->setQuantite($qty);
                        $order->addOrderItem($orderItem);
                    }
                }
            }
            $entityManager->flush();

            $this->addFlash('success', 'Commande modifiée avec succès !');

            return $this->redirectToRoute('order_index');
        }

        return $this->render('order/edit.html.twig', [
            'order' => $order,
            'form' => $form,
            'menuByCat' => $menuByCat,
            'currentQuantities' => $currentQuantities,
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
