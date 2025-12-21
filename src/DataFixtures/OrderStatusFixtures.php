<?php

namespace App\DataFixtures;

use App\Entity\OrderStatus;
use App\Factory\OrderStatusFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class OrderStatusFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $jsonPath = __DIR__.'/data/MenuCategory.json';

        $jsonContent = file_get_contents($jsonPath);

        $orderStatus = json_decode($jsonContent, true);

        foreach ($orderStatus as $statusData) {
            OrderStatusFactory::createOne([
                'name' => ucfirst($statusData['name']),
            ]);
        }

        $manager->flush();
    }
}
