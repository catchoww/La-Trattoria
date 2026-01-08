<?php

namespace App\DataFixtures;

use App\Factory\MenuCategoryFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class MenuCategoryFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $jsonPath = __DIR__.'/data/MenuCategory.json';

        $jsonContent = file_get_contents($jsonPath);

        $categories = json_decode($jsonContent, true);

        foreach ($categories as $categoryData) {
            MenuCategoryFactory::createOne([
                'name' => ucfirst($categoryData['name']),
            ]);
        }

        $manager->flush();
    }
}
