<?php

namespace App\Service;

use App\Repository\MenuItemRepository;

class MenuOrderService
{
    public function __construct(
        private readonly MenuItemRepository $menuItemRepository,
    ) {
    }

    /**
     * Récupère tous les items et les trie par catégorie dans un tableau.
     */
    public function getMenuOrganizedByCategory(): array
    {
        $items = $this->menuItemRepository->findBy([], ['name' => 'ASC']);

        $menuByCat = [
            'Entrées' => [],
            'Plats' => [],
            'Desserts' => [],
            'Boissons' => [],
        ];

        foreach ($items as $item) {
            // Attention : Assure-toi que getMenuCategory() ne renvoie pas null
            if (!$item->getMenuCategory()) {
                continue;
            }

            $catId = $item->getMenuCategory()->getId();
            switch ($catId) {
                case 1:
                    $menuByCat['Entrées'][] = $item;
                    break;
                case 2:
                    $menuByCat['Plats'][] = $item;
                    break;
                case 3:
                    $menuByCat['Desserts'][] = $item;
                    break;
                case 4:
                    $menuByCat['Boissons'][] = $item;
                    break;
            }
        }

        return $menuByCat;
    }
}
