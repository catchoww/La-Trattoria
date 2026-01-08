<?php

namespace App\Controller\Employee;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Entity\OrderStatus;
use App\Form\OrderType;
use App\Repository\MenuItemRepository;
use App\Repository\OrderRepository;
use App\Service\MenuOrderService;
use App\Service\StockManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/employee/order')]
final class OrderController extends AbstractController
{
    #[Route('/', name: 'employee_order_index')]
    public function index(
        OrderRepository $orderRepository,
        EntityManagerInterface $em,
    ): Response {
        $statusPrise = $em->getRepository(OrderStatus::class)->findOneBy(['name' => 'Prise']);
        $statusEnPreparation = $em->getRepository(OrderStatus::class)->findOneBy(['name' => 'En préparation']);
        $statusServie = $em->getRepository(OrderStatus::class)->findOneBy(['name' => 'Servie']);

        return $this->render('employee/order/index.html.twig', [
            'ordersPrise' => $orderRepository->findBy(['status' => $statusPrise]),
            'ordersEnPreparation' => $orderRepository->findBy(['status' => $statusEnPreparation]),
            'ordersServie' => $orderRepository->findBy(['status' => $statusServie]),
        ]);
    }

    #[Route('/new', name: 'employee_order_new', methods: ['GET', 'POST'])]
    public function new(Request $request, MenuItemRepository $menuItemRepository, EntityManagerInterface $entityManager, MenuOrderService $menuOrderService): Response
    {
        $order = new Order();
        $form = $this->createForm(OrderType::class, $order);
        $form->handleRequest($request);

        $menuByCat = $menuOrderService->getMenuOrganizedByCategory();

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
                        $orderItem->setQuantity($qty);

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

                return $this->redirectToRoute('employee_order_index');
            }
        }

        return $this->render('employee/order/new.html.twig', [
            'order' => $order,
            'form' => $form->createView(),
            'menuByCat' => $menuByCat,
        ]);
    }

    #[Route('/{id}/edit', name: 'employee_order_edit')]
    public function edit(Request $request, Order $order, MenuItemRepository $menuItemRepository, EntityManagerInterface $entityManager, MenuOrderService $menuOrderService): Response
    {
        $form = $this->createForm(OrderType::class, $order);
        $form->handleRequest($request);

        $menuByCat = $menuOrderService->getMenuOrganizedByCategory();

        $form = $this->createForm(OrderType::class, $order);
        $form->handleRequest($request);

        $currentQuantities = [];
        foreach ($order->getOrderItems() as $orderItem) {
            $currentQuantities[$orderItem->getMenuItem()->getId()] = $orderItem->getQuantity();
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
                        $existingItem->setQuantity($qty);
                    } else {
                        $order->removeOrderItem($existingItem);
                        $entityManager->remove($existingItem);
                    }
                } elseif ($qty > 0) {
                    $menuItem = $menuItemRepository->find($itemId);
                    if ($menuItem) {
                        $orderItem = new OrderItem();
                        $orderItem->setMenuItem($menuItem);
                        $orderItem->setQuantity($qty);
                        $order->addOrderItem($orderItem);
                    }
                }
            }
            $entityManager->flush();

            $this->addFlash('success', 'Commande modifiée avec succès !');

            return $this->redirectToRoute('employee_order_index');
        }

        return $this->render('employee/order/edit.html.twig', [
            'order' => $order,
            'form' => $form,
            'menuByCat' => $menuByCat,
            'currentQuantities' => $currentQuantities,
        ]);
    }

    #[Route('/{id}', name: 'employee_order_delete', methods: ['POST'])]
    public function delete(
        Request $request,
        Order $order,
        EntityManagerInterface $em,
        StockManager $stockManager)
    : Response {
        if ($this->isCsrfTokenValid('delete'.$order->getId(), $request->request->get('_token'))) {

            $status = $order->getStatus()->getName();
            if ($status === 'En préparation' || $status === 'Servie') {
                $stockManager->updateStock($order, true);
            }

            $em->remove($order);
            $em->flush();
            $this->addFlash('success', 'Commande supprimée et stocks restaurés si nécessaire.');
        }

        return $this->redirectToRoute('employee_order_index');
    }

    #[Route('/{id}/update-status/{status}', name: 'order_update_status', methods: ['GET', 'POST'])]
    public function updateStatus(
        Order $order,
        string $status,
        EntityManagerInterface $em,
        StockManager $stockManager
    ): Response {
        $newStatus = $em->getRepository(OrderStatus::class)->findOneBy(['name' => $status]);

        if (!$newStatus) {
            $this->addFlash('error', 'Statut introuvable.');
            return $this->redirectToRoute('employee_order_index');
        }

        if ($status === 'En préparation' && $order->getStatus()->getName() === 'Prise') {
            $stockManager->updateStock($order, false);
            $this->addFlash('success', 'Commande validée et stocks mis à jour !');
        }

        $order->setStatus($newStatus);
        $em->flush();

        return $this->redirectToRoute('employee_order_index');
    }
}
