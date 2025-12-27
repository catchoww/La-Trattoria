<?php

namespace App\DataFixtures;

use App\Factory\TableFactory;

final class TableJsonLoader
{
    public function load(string $jsonPath): void
    {
        $tables = json_decode(file_get_contents($jsonPath), true);

        foreach ($tables as $data) {
            TableFactory::createOne([
                'places' => $data['places'],
                'occupied' => $data['occupied'],
            ]);
        }
    }
}
