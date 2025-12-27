<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture implements DependentFixtureInterface
{
    public function getDependencies(): array
    {
        return [
            MenuCategoryFixtures::class,
            MenuItemFixtures::class,
            OrderFixtures::class,
            TableFixtures::class,
            OrderStatusFixtures::class,
        ];
    }

    public function load(ObjectManager $manager): void
    {
        // Nada

        $manager->flush();
    }
}
