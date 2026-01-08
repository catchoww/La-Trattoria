<?php

namespace App\DataFixtures;

use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class UserFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Philippe Etchebest - Admin
        UserFactory::createOne([
            'firstname' => 'Philippe',
            'lastname' => 'Etchebest',
            'email' => 'root@example.com',
            'roles' => ['ROLE_ADMIN'],
            'password' => 'test',
        ]);

        // Eloy Spinnler - User
        UserFactory::createOne([
            'firstname' => 'Eloy',
            'lastname' => 'Spinnler',
            'email' => 'user@example.com',
            'roles' => ['ROLE_EMPLOYEE'],
            'password' => 'test',
        ]);

        // Pour plus tard gérer les employés
        // UserFactory::createMany(10);

        $manager->flush();
    }
}
