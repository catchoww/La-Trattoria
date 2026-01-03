<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Entity\FoodStock;
use App\Entity\EquipmentStock;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function index(): Response
    {
        return $this->render('admin/index.html.twig');
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Sae3 01 Real'); // a changer par le nom du resto ou autre
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');
        yield MenuItem::section('Utilisateurs');
        yield MenuItem::linkToCrud('Employés', 'fa fa-user', User::class);
        yield MenuItem::section('Gestion des Stocks');
        yield MenuItem::linkToCrud('Nourriture', 'fas fa-utensils', FoodStock::class);
        yield MenuItem::linkToCrud('Équipement', 'fas fa-tools', EquipmentStock::class);
    }
}
