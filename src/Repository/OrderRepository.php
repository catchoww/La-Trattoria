<?php

namespace App\Repository;

use App\Entity\Order;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Order>
 */
class OrderRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Order::class);
    }

    public function countTotalRevenue(): float
    {
        return (float) $this->createQueryBuilder('o')
            ->select('SUM(m.price * oi.quantity)')
            ->join('o.orderItems', 'oi')
            ->join('oi.menuItem', 'm')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countTodaysOrders(): int
    {
        $start = new \DateTime('today midnight');
        $end = new \DateTime('tomorrow midnight');

        return (int) $this->createQueryBuilder('o')
            ->select('COUNT(o.id)')
            ->where('o.date >= :start AND o.date < :end')
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countTotalItemsSold(): int
    {
        return (int) $this->createQueryBuilder('o')
            ->select('SUM(oi.quantity)')
            ->join('o.orderItems', 'oi')
            ->join('oi.menuItem', 'm')
            ->where('m.menuCategory != :categoryId')
            ->setParameter('categoryId', 4)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
