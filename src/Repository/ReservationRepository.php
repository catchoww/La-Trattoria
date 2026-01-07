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
            ->where('r.date < :today AND r.status NOT LIKE :stat')
            ->orWhere('r.date = :today AND r.time < :currentTime AND r.status NOT LIKE :stat')
            ->setParameter('today', $today)
            ->setParameter('currentTime', $currentTime)
            ->setParameter('stat', 'annulée')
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
            ->where('r.date > :today AND r.status NOT LIKE :stat AND r.status NOT LIKE :stat2')
            ->orWhere('r.date = :today AND r.time > :currentTime AND r.status NOT LIKE :stat AND r.status NOT LIKE :stat2')
            ->setParameter('today', $today)
            ->setParameter('currentTime', $currentTime)
            ->setParameter('stat', 'annulée')
            ->setParameter('stat2', 'arrivée')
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

    public function findToday(): array
    {
        $today = (new \DateTimeImmutable())->format('Y-m-d');

        return $this->createQueryBuilder('r')
            ->where('r.date = :today AND r.status NOT LIKE :stat')
            ->setParameter('today', $today)
            ->setParameter('stat', 'annulée')
            ->orderBy('r.time', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findThisWeek(): array
    {
        $now = new \DateTimeImmutable();
        $start = $now->modify('monday this week')->format('Y-m-d');
        $end = $now->modify('sunday this week')->format('Y-m-d');

        return $this->createQueryBuilder('r')
            ->where('r.date BETWEEN :start AND :end AND r.status NOT LIKE :stat')
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->setParameter('stat', 'annulée')
            ->orderBy('r.date', 'ASC')
            ->addOrderBy('r.time', 'ASC')
            ->getQuery()
            ->getResult();
    }

    // la c'est pour la barre de recherche
    public function search(string $query): array
    {
        return $this->createQueryBuilder('r')
            ->where('r.firstname LIKE :q AND r.status NOT LIKE :stat')
            ->orWhere('r.lastname LIKE :q')
            ->orWhere('r.code LIKE :q')
            ->setParameter('q', '%'.$query.'%')
            ->setParameter('stat', 'annulée')
            ->orderBy('r.date', 'ASC')
            ->addOrderBy('r.time', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findCancelled(): array
    {
        $today = (new \DateTimeImmutable())->format('Y-m-d');

        return $this->createQueryBuilder('r')
            ->where('r.status LIKE :stat')
            ->setParameter('stat', 'annulée')
            ->orderBy('r.time', 'ASC')
            ->getQuery()
            ->getResult();
    }


    public function findByDate(\DateTimeInterface $date): array
    {
        return $this->createQueryBuilder('r')
            ->where('r.date = :date')
            ->setParameter('date', $date->format('Y-m-d'))
            ->orderBy('r.time', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByMonth(int $year, int $month): array
    {
        $start = sprintf('%04d-%02d-01', $year, $month);
        $end = (new \DateTimeImmutable($start))->modify('last day of this month')->format('Y-m-d');

        return $this->createQueryBuilder('r')
            ->where('r.date BETWEEN :start AND :end')
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->orderBy('r.date', 'ASC')
            ->addOrderBy('r.time', 'ASC')
            ->getQuery()
            ->getResult();
    }


}
