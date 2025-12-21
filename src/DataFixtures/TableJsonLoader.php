<?php

namespace App\DataFixtures;

use App\Factory\MenuCategoryFactory;
use App\Factory\MenuItemFactory;

final class TableJsonLoader
{
    public function load(string $jsonPath): void
    {
        $tables = json_decode(file_get_contents($jsonPath), true);

        foreach ($tables as $data) {
            MenuItemFactory::createOne([
                'places' => $data['places'],
                'occupied' => $data['occupied'],
            ]);
        }
    }
}
