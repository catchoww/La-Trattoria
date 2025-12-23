<?php
declare(strict_types=1);

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class EquipmentStockFixtures extends Fixture
{
    public function __construct(
        private EquipmentStockJsonLoader $loader
    )
    {
    }

    public function load(ObjectManager $manager): void
    {
        $this->loader->load(__DIR__ . '/data/EquipmentStock.json');
    }
}
