<?php

namespace App\Command;

use App\Entity\FoodStock;
use App\Entity\MenuItem;
use App\Entity\Order;
use App\Entity\OrderItem;
use App\Entity\OrderStatus;
use App\Entity\Reservation;
use App\Entity\Restaurant;
use App\Entity\Table;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Prépare la démo en ligne, après le chargement des fixtures : comptes publics,
 * commandes et réservations datées autour du jour où le conteneur démarre.
 */
#[AsCommand(name: 'app:demo:seed', description: 'Remplit la base de démo autour de la date du jour')]
class DemoSeedCommand extends Command
{
    public const PASSWORD = 'demo';

    private const FIRSTNAMES = ['Camille', 'Lucas', 'Léa', 'Hugo', 'Chloé', 'Louis', 'Manon', 'Jules', 'Inès', 'Sarah', 'Tom', 'Emma', 'Paul', 'Jade', 'Arthur', 'Zoé'];
    private const LASTNAMES = ['Martin', 'Bernard', 'Dubois', 'Thomas', 'Robert', 'Richard', 'Petit', 'Durand', 'Leroy', 'Moreau', 'Simon', 'Laurent', 'Lefebvre', 'Michel', 'Garcia', 'David'];
    private const SLOTS = ['12:00', '13:00', '14:00', '19:00', '20:00', '21:00', '22:00'];

    private int $people = 0;

    public function __construct(
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $hasher,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        // même tirage à chaque démarrage, seules les dates suivent le calendrier
        mt_srand(2026);
        $today = new \DateTimeImmutable('today');

        $this->em->createQuery('DELETE FROM App\Entity\OrderItem')->execute();
        $this->em->createQuery('DELETE FROM App\Entity\Order')->execute();
        $this->em->createQuery('DELETE FROM App\Entity\Reservation')->execute();
        $this->em->createQuery('DELETE FROM App\Entity\User')->execute();

        $this->addUser('admin@demo.fr', ['ROLE_ADMIN'], 'Admin');
        $this->addUser('employe@demo.fr', ['ROLE_EMPLOYEE'], 'Employé');
        $this->moveExpirationDates($today);
        $reservations = $this->addReservations($today);
        $orders = $this->addOrders($today);
        $this->em->flush();

        (new SymfonyStyle($input, $output))->success(sprintf('Démo prête : %d réservations, %d commandes.', $reservations, $orders));

        return Command::SUCCESS;
    }

    private function addUser(string $email, array $roles, string $firstname): void
    {
        $user = (new User())
            ->setEmail($email)
            ->setRoles($roles)
            ->setFirstname($firstname)
            ->setLastname('Démo');
        $user->setPassword($this->hasher->hashPassword($user, self::PASSWORD));
        $this->em->persist($user);
    }

    // les fixtures tirent les DLC à la date du build : on les recale pour garder
    // quelques alertes « DLC proche » sur le tableau de bord
    private function moveExpirationDates(\DateTimeImmutable $today): void
    {
        foreach ($this->em->getRepository(FoodStock::class)->findAll() as $i => $stock) {
            $stock->setExpirationDate($today->modify(sprintf('+%d days', 2 + ($i * 11) % 60)));
        }
    }

    private function addReservations(\DateTimeImmutable $today): int
    {
        $restaurant = $this->em->getRepository(Restaurant::class)->findOneBy([]);
        $now = date('H:i');
        $count = 0;

        for ($day = -7; $day <= 10; ++$day) {
            $date = $today->modify(sprintf('%+d days', $day));
            $slots = self::SLOTS;
            shuffle($slots);

            foreach (array_slice($slots, 0, mt_rand(3, 6)) as $time) {
                $status = match (true) {
                    $day < 0, 0 === $day && $time < $now => 1 === mt_rand(1, 10) ? 'annulée' : 'arrivée',
                    default => 1 === mt_rand(1, 12) ? 'annulée' : 'passée',
                };

                $this->em->persist($this->reservation($restaurant, $date, $time, $status));
                ++$count;
            }
        }

        return $count;
    }

    private function reservation(Restaurant $restaurant, \DateTimeImmutable $date, string $time, string $status): Reservation
    {
        $firstname = self::FIRSTNAMES[mt_rand(0, count(self::FIRSTNAMES) - 1)];
        $lastname = self::LASTNAMES[mt_rand(0, count(self::LASTNAMES) - 1)];
        ++$this->people;

        return (new Reservation())
            ->setRestaurant($restaurant)
            ->setFirstname($firstname)
            ->setLastname($lastname)
            ->setEmail(sprintf('client%d@example.com', $this->people))
            ->setPhone(sprintf('06 39 98 %02d %02d', intdiv($this->people, 100), $this->people % 100))
            ->setNbPersons(mt_rand(2, 8))
            ->setDate(\DateTime::createFromImmutable($date))
            ->setTime($time)
            ->setStatus($status);
    }

    private function addOrders(\DateTimeImmutable $today): int
    {
        $tables = $this->em->getRepository(Table::class)->findAll();
        $menu = $this->em->getRepository(MenuItem::class)->findAll();
        $statuses = [];
        foreach ($this->em->getRepository(OrderStatus::class)->findAll() as $status) {
            $statuses[$status->getName()] = $status;
        }
        $count = 0;

        // quelques jours servis pour le chiffre d'affaires et les meilleures ventes
        for ($day = -5; $day <= -1; ++$day) {
            for ($i = mt_rand(3, 5); $i > 0; --$i) {
                $date = $today->modify(sprintf('%+d days', $day))->setTime(mt_rand(0, 1) ? 12 : 19, mt_rand(0, 3) * 15);
                $this->em->persist($this->order($tables, $menu, $statuses['Servie'], $date));
                ++$count;
            }
        }

        // le service en cours : une commande dans chaque colonne de l'espace employé
        foreach (['Prise', 'Prise', 'En préparation', 'En préparation', 'Servie', 'Servie'] as $i => $name) {
            $date = (new \DateTimeImmutable())->modify(sprintf('-%d minutes', 10 + $i * 20));
            $this->em->persist($this->order($tables, $menu, $statuses[$name], $date));
            ++$count;
        }

        return $count;
    }

    /**
     * @param Table[]    $tables
     * @param MenuItem[] $menu
     */
    private function order(array $tables, array $menu, OrderStatus $status, \DateTimeImmutable $date): Order
    {
        $order = (new Order())
            ->setLaTable($tables[mt_rand(0, count($tables) - 1)])
            ->setStatus($status)
            ->setDate(\DateTime::createFromImmutable($date));

        $dishes = $menu;
        shuffle($dishes);
        foreach (array_slice($dishes, 0, mt_rand(1, 4)) as $dish) {
            $order->addOrderItem((new OrderItem())->setMenuItem($dish)->setQuantity(mt_rand(1, 3)));
        }

        return $order;
    }
}
