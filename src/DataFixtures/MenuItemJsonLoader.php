<?php

namespace App\DataFixtures;

use App\Factory\MenuCategoryFactory;
use App\Factory\MenuItemFactory;

final class MenuItemJsonLoader
{
    public function load(string $jsonPath): void
    {
        $items = json_decode(file_get_contents($jsonPath), true);

        foreach ($items as $data) {
            MenuItemFactory::createOne([
                'name' => $data['name'],
                'price' => $data['price'] ?? null,
                'menuCategory' => isset($data['menuCategory'])
                ? MenuCategoryFactory::find($data['menuCategory'])
                : null,
            ]);
        }
    }
}
