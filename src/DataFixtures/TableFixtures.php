<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class TableFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(
        private readonly TableJsonLoader $loader,
    ) {
    }

    public function getDependencies(): array
    {
        return [OrderFixtures::class];
    }

    public function load(ObjectManager $manager): void
    {
        $this->loader->load(__DIR__.'/data/Table.json');
    }
}
