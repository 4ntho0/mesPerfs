<?php

namespace App\Repository;

use App\Entity\Rang;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Rang>
 */
class RangRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Rang::class);
    }

    public function findByXp(int $xp): ?Rang
    {
        return $this->createQueryBuilder('r')
            ->where('r.xpMin <= :xp')
            ->setParameter('xp', $xp)
            ->orderBy('r.xpMin', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
