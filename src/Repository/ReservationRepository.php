<?php

namespace App\Repository;

use App\Entity\Reservation;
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
        string $time,
    ): bool {
        return (bool) $this->createQueryBuilder('r')
            ->select('COUNT(r.id)')
            ->where('r.email = :email')
            ->andWhere('r.date = :date')
            ->andWhere('r.time = :time')
            ->setParameter('email', $email)
            ->setParameter('date', $date->format('Y-m-d'))
            ->setParameter('time', $time)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countPersonsAtDateTime(
        \DateTimeInterface $date,
        string $time,
    ): int {
        return (int) $this->createQueryBuilder('r')
            ->select('COALESCE(SUM(r.nbPersons), 0)')
            ->Where('r.date = :date')
            ->andWhere('r.time = :time')
            ->setParameter('date', $date)
            ->setParameter('time', $time)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findAllPassed(): array
    {
        $now = new \DateTimeImmutable();
        $today = $now->format('Y-m-d');
        $currentTime = $now->format('H:i');

        return $this->createQueryBuilder('r')
            ->where('r.date < :today')
            ->orWhere('r.date = :today AND r.time < :currentTime')
            ->setParameter('today', $today)
            ->setParameter('currentTime', $currentTime)
            ->orderBy('r.date', 'ASC')
            ->addOrderBy('r.time', 'ASC')
            ->getQuery()
            ->getResult();
    }


    public function findAllPending(): array
    {
        $now = new \DateTimeImmutable();
        $today = $now->format('Y-m-d');
        $currentTime = $now->format('H:i');

        return $this->createQueryBuilder('r')
            ->where('r.date > :today')
            ->orWhere('r.date = :today AND r.time > :currentTime')
            ->setParameter('today', $today)
            ->setParameter('currentTime', $currentTime)
            ->orderBy('r.date', 'DESC')
            ->addOrderBy('r.time', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findAll(): array
    {
        return $this->createQueryBuilder('r')
            ->orderBy('r.date', 'ASC')
            ->addOrderBy('r.time', 'ASC')
            ->getQuery()
            ->getResult();
    }


}
