<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Factory\EquipmentStockFactory;

final class EquipmentStockJsonLoader
{
    public function load(string $jsonPath): void
    {
        $items = json_decode(file_get_contents($jsonPath), true);

        foreach ($items as $data) {
            EquipmentStockFactory::createOne([
                'name' => $data['name'],
            ]);
        }
    }
}
