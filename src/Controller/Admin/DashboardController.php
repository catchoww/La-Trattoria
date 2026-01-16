<?php

namespace App\Controller\Admin;

use App\Entity\Restaurant;
use App\Entity\EquipmentStock;
use App\Entity\FoodStock;
use App\Entity\MenuCategory;
use App\Entity\User;
use App\Entity\MenuItem;
use App\Repository\StockItemRepository;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem as ConfigMenu;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    private StockItemRepository $stockRepository;

    public function __construct(StockItemRepository $stockRepository)
    {
        $this->stockRepository = $stockRepository;
    }

    public function index(): Response
    {
        $stockItems = $this->stockRepository->findAll();

        $alerts = ['lowStock' => 0, 'shortDlc' => 0, 'badCondition' => 0];
        $dateThreshold = (new \DateTime())->modify('+7 days');

        foreach ($stockItems as $item) {
            if ($item instanceof FoodStock && $item->getQuantity() < 5) {
                ++$alerts['lowStock'];
            }
            if ($item instanceof FoodStock && $item->getExpirationDate() <= $dateThreshold) {
                ++$alerts['shortDlc'];
            }
            if ($item instanceof EquipmentStock && 'À remplacer' === $item->getConditionState()) {
                ++$alerts['badCondition'];
            }
        }

        return $this->render('admin/index.html.twig', ['alerts' => $alerts]);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('La Trattoria');
    }

    public function configureAssets(): Assets
    {
        return Assets::new()->addHtmlContentToBody('<script>
            document.addEventListener("DOMContentLoaded", function() {
                var logo = document.querySelector("a.logo");
                if (logo) {
                    logo.setAttribute("href", "/");
                }
            });
        </script>');
    }

    public function configureMenuItems(): iterable
    {
        yield ConfigMenu::linkToDashboard('Dashboard', 'fa fa-home');

        yield ConfigMenu::section('Restaurant');
        yield ConfigMenu::linkToCrud('Informations du restaurant', 'fas fa-store', Restaurant::class);
        yield ConfigMenu::linkToRoute('Rapports', 'fa fa-chart-pie', 'app_admin_stats');


        yield ConfigMenu::section('Utilisateurs');
        yield ConfigMenu::linkToCrud('Employés', 'fa fa-user', User::class);

        yield ConfigMenu::section('Carte du restaurant');
        yield ConfigMenu::linkToCrud('Catégories', 'fas fa-list', MenuCategory::class);
        yield ConfigMenu::linkToCrud('Éléments du menu', 'fas fa-utensils', MenuItem::class);

        yield ConfigMenu::section('Gestion des Stocks');
        yield ConfigMenu::linkToCrud('Nourriture', 'fas fa-utensils', FoodStock::class);
        yield ConfigMenu::linkToCrud('Équipement', 'fas fa-tools', EquipmentStock::class);
    }
}
