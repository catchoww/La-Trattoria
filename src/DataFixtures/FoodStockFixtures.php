<?php

declare(strict_types=1);

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class FoodStockFixtures extends Fixture
{
    public function __construct(
        private FoodStockJsonLoader $loader,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        // On lance le chargement du fichier JSON
        $this->loader->load(__DIR__.'/data/FoodStock.json');
    }
}
