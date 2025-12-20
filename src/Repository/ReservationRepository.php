<?php

namespace App\Repository;

use App\Entity\Reservation;
use App\Entity\Restaurant;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Reservation>
 */
class ReservationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Reservation::class);
    }

    //    /**
    //     * @return Reservation[] Returns an array of Reservation objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('r')
    //            ->andWhere('r.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('r.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Reservation
    //    {
    //        return $this->createQueryBuilder('r')
    //            ->andWhere('r.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    public function existsForEmailAtDateTime(
        string $email,
        \DateTimeInterface $date,
        \DateTimeInterface $time,
    ): bool {
        return (bool) $this->createQueryBuilder('r')
            ->select('COUNT(r.id)')
            ->where('r.email = :email')
            ->andWhere('r.date = :date')
            ->andWhere('r.time = :time')
            ->setParameter('email', $email)
            ->setParameter('date', $date)
            ->setParameter('time', $time)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countPersonsAtDateTime(
        Restaurant $restaurant,
        \DateTimeInterface $date,
        \DateTimeInterface $time,
    ): int {
        return (int) $this->createQueryBuilder('r')
            ->select('COALESCE(SUM(r.nbPersons), 0)')
            ->where('r.restaurant = :restaurant')
            ->andWhere('r.date = :date')
            ->andWhere('r.time = :time')
            ->setParameter('restaurant', $restaurant)
            ->setParameter('date', $date)
            ->setParameter('time', $time)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
