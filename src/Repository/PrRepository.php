<?php

namespace App\Repository;

use App\Entity\Pr;
use App\Entity\User;
use App\Entity\ExerciceReference;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class PrRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Pr::class);
    }

    public function findByUserAndExercice(
        User $user,
        ExerciceReference $exerciceReference
    ): ?Pr {
        return $this->createQueryBuilder('p')
            ->andWhere('p.idUser = :user')
            ->andWhere('p.idExerciceReference = :exercice')
            ->setParameter('user', $user)
            ->setParameter('exercice', $exerciceReference)
            ->getQuery()
            ->getOneOrNullResult();
    }
    public function findBestPrForExercice(
        ExerciceReference $exerciceReference
    ): ?Pr {
        return $this->createQueryBuilder('p')
            ->andWhere('p.idExerciceReference = :exercice')
            ->setParameter('exercice', $exerciceReference)
            ->orderBy('p.poids', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }
}