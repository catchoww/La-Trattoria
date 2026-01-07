<?php

namespace App\DataFixtures;

use App\Factory\FoodStockFactory;

final class FoodStockJsonLoader
{
    public function load(string $jsonPath): void
    {
        $items = json_decode(file_get_contents($jsonPath), true);

        foreach ($items as $data) {
            FoodStockFactory::createOne([
                'name' => $data['name'],
            ]);
        }
    }
}
