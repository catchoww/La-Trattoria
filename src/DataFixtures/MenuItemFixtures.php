<?php

namespace App\DataFixtures;

use App\Factory\MenuItemFactory;
use App\Repository\MenuCategoryRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class MenuItemFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(
        private MenuItemJsonLoader $loader
    ) {}

    public function getDependencies(): array
    {
        return [MenuCategoryFixtures::class];
    }

    public function load(ObjectManager $manager): void
    {
        $this->loader->load(__DIR__.'/data/MenuItem.json');
    }

}
