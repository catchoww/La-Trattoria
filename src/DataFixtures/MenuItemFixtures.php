<?php

namespace App\DataFixtures;

use App\Factory\MenuItemFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class MenuItemFixtures extends Fixture implements DependentFixtureInterface
{
    public function getDependencies(): array
    {
        return [
            MenuCategoryFixtures::class,
        ];
    }



    public function load(ObjectManager $manager): void
    {
        MenuItemFactory::createMany(10);


        $manager->flush();
    }
}
