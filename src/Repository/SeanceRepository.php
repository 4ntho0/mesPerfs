<?php

namespace App\Repository;

use App\Entity\Seance;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Seance>
 */
class SeanceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Seance::class);
    }

    public function findDernieresTerminees($user): array
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.idUser = :user')
            ->andWhere('s.heureFin IS NOT NULL')
            ->setParameter('user', $user)
            ->orderBy('s.date', 'DESC')
            ->addOrderBy('s.id', 'DESC')
            ->setMaxResults(5)
            ->getQuery()
            ->getResult();
    }
}
