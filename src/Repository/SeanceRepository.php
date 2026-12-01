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

    /**
     * Récupère les dernières séances terminées.
     * Utilisé sur la page d'accueil.
     */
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

    /**
     * Récupère les séances d'un utilisateur avec pagination.
     */
    public function findPaginatedByUser(
        $user,
        int $page = 1,
        int $limit = 15
    ): array {
        return $this->createQueryBuilder('s')
            ->andWhere('s.idUser = :user')
            ->setParameter('user', $user)
            ->orderBy('s.date', 'DESC')
            ->addOrderBy('s.id', 'DESC')
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Compte le nombre total de séances d'un utilisateur.
     */
    public function countByUser($user): int
    {
        return (int) $this->createQueryBuilder('s')
            ->select('COUNT(s.id)')
            ->andWhere('s.idUser = :user')
            ->setParameter('user', $user)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Calcule les statistiques globales d'un utilisateur.
     */
    public function getStatsByUser($user): array
    {
        // Nombre total de séances
        $totalSeances = $this->countByUser($user);

        // Nombre total d'exercices réalisés
        $totalExercices = (int) $this->createQueryBuilder('s')
            ->select('COUNT(e.id)')
            ->innerJoin('s.muscleSeances', 'ms')
            ->innerJoin('ms.exerciceSeances', 'e')
            ->andWhere('s.idUser = :user')
            ->setParameter('user', $user)
            ->getQuery()
            ->getSingleScalarResult();

        // XP totale gagnée
        $totalXp = (int) ($this->createQueryBuilder('s')
            ->select('COALESCE(SUM(s.xpGagnee), 0)')
            ->andWhere('s.idUser = :user')
            ->setParameter('user', $user)
            ->getQuery()
            ->getSingleScalarResult());

        // Récupération des séances terminées
        $seancesTerminees = $this->createQueryBuilder('s')
            ->andWhere('s.idUser = :user')
            ->andWhere('s.heureFin IS NOT NULL')
            ->setParameter('user', $user)
            ->getQuery()
            ->getResult();

        // Calcul du temps total d'entraînement en minutes
        $totalDureeMinutes = 0;

        foreach ($seancesTerminees as $seance) {

            $debut = $seance->getHeureDebut();
            $fin = $seance->getHeureFin();

            if ($debut === null || $fin === null) {
                continue;
            }

            $debutMinutes = ((int) $debut->format('H') * 60)
                + (int) $debut->format('i');

            $finMinutes = ((int) $fin->format('H') * 60)
                + (int) $fin->format('i');

            $duree = $finMinutes - $debutMinutes;

            // Gestion d'une séance passant minuit
            if ($duree < 0) {
                $duree += 1440;
            }

            $totalDureeMinutes += $duree;
        }

        return [
            'seances' => $totalSeances,
            'exercices' => $totalExercices,
            'xp' => $totalXp,
            'dureeMinutes' => $totalDureeMinutes,
        ];
    }
    /**
     * Récupère les séances commencées depuis plus de 24 heures
     * et qui ne sont pas encore terminées.
     */
    public function findSeancesACloturerAutomatiquement(): array
    {
        $limite = new \DateTimeImmutable('-24 hours');

        $seancesEnCours = $this->createQueryBuilder('s')
            ->andWhere('s.heureFin IS NULL')
            ->getQuery()
            ->getResult();

        return array_filter($seancesEnCours, function (Seance $seance) use ($limite) {
            $date = $seance->getDate();
            $heureDebut = $seance->getHeureDebut();

            if ($date === null || $heureDebut === null) {
                return false;
            }

            $debut = new \DateTimeImmutable(
                $date->format('Y-m-d') . ' ' . $heureDebut->format('H:i:s')
            );

            return $debut <= $limite;
        });
    }

    /**
     * Récupère la dernière séance encore en cours d'un utilisateur.
     */
    public function findSeanceEnCoursByUser($user): ?Seance
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.idUser = :user')
            ->andWhere('s.heureFin IS NULL')
            ->setParameter('user', $user)
            ->orderBy('s.date', 'DESC')
            ->addOrderBy('s.id', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }
    /**
     * Récupère les statistiques de la semaine en cours.
     * La semaine commence le lundi et se termine le dimanche.
     */
    public function getStatsSemaineByUser($user): array
    {
        $debutSemaine = new \DateTime('monday this week');
        $debutSemaine->setTime(0, 0, 0);

        $finSemaine = clone $debutSemaine;
        $finSemaine->modify('+1 week');

        $seances = $this->createQueryBuilder('s')
            ->andWhere('s.idUser = :user')
            ->andWhere('s.heureFin IS NOT NULL')
            ->andWhere('s.date >= :debut')
            ->andWhere('s.date < :fin')
            ->setParameter('user', $user)
            ->setParameter('debut', $debutSemaine)
            ->setParameter('fin', $finSemaine)
            ->orderBy('s.date', 'ASC')
            ->getQuery()
            ->getResult();

        $nombreSeances = count($seances);
        $totalXp = 0;
        $totalDureeMinutes = 0;

        foreach ($seances as $seance) {

            $totalXp += (int) $seance->getXpGagnee();

            $debut = $seance->getHeureDebut();
            $fin = $seance->getHeureFin();

            if ($debut === null || $fin === null) {
                continue;
            }

            $debutMinutes = ((int) $debut->format('H') * 60)
                + (int) $debut->format('i');

            $finMinutes = ((int) $fin->format('H') * 60)
                + (int) $fin->format('i');

            $duree = $finMinutes - $debutMinutes;

            if ($duree < 0) {
                $duree += 1440;
            }

            $totalDureeMinutes += $duree;
        }

        return [
            'seances' => $nombreSeances,
            'xp' => $totalXp,
            'dureeMinutes' => $totalDureeMinutes,
        ];
    }

    /**
     * Compte uniquement les séances terminées d'un utilisateur.
     */
    public function countTermineesByUser($user): int
    {
        return (int) $this->createQueryBuilder('s')
            ->select('COUNT(s.id)')
            ->andWhere('s.idUser = :user')
            ->andWhere('s.heureFin IS NOT NULL')
            ->setParameter('user', $user)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Récupère les séances terminées d'un utilisateur avec pagination.
     */
    public function findPaginatedTermineesByUser(
        $user,
        int $page = 1,
        int $limit = 10
    ): array {
        return $this->createQueryBuilder('s')
            ->andWhere('s.idUser = :user')
            ->andWhere('s.heureFin IS NOT NULL')
            ->setParameter('user', $user)
            ->orderBy('s.date', 'DESC')
            ->addOrderBy('s.id', 'DESC')
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Calcule les statistiques des séances terminées.
     */
    public function getStatsTermineesByUser($user): array
    {
        $totalSeances = $this->countTermineesByUser($user);

        // Nombre total d'exercices
        $totalExercices = (int) $this->createQueryBuilder('s')
            ->select('COUNT(e.id)')
            ->innerJoin('s.muscleSeances', 'ms')
            ->innerJoin('ms.exerciceSeances', 'e')
            ->andWhere('s.idUser = :user')
            ->andWhere('s.heureFin IS NOT NULL')
            ->setParameter('user', $user)
            ->getQuery()
            ->getSingleScalarResult();

        // XP totale
        $totalXp = (int) $this->createQueryBuilder('s')
            ->select('COALESCE(SUM(s.xpGagnee), 0)')
            ->andWhere('s.idUser = :user')
            ->andWhere('s.heureFin IS NOT NULL')
            ->setParameter('user', $user)
            ->getQuery()
            ->getSingleScalarResult();

        // Récupération des séances terminées
        $seances = $this->createQueryBuilder('s')
            ->andWhere('s.idUser = :user')
            ->andWhere('s.heureFin IS NOT NULL')
            ->setParameter('user', $user)
            ->getQuery()
            ->getResult();

        $totalDureeMinutes = 0;

        foreach ($seances as $seance) {
            $debut = $seance->getHeureDebut();
            $fin = $seance->getHeureFin();

            if ($debut === null || $fin === null) {
                continue;
            }

            $debutMinutes = ((int) $debut->format('H') * 60)
                + (int) $debut->format('i');

            $finMinutes = ((int) $fin->format('H') * 60)
                + (int) $fin->format('i');

            $duree = $finMinutes - $debutMinutes;

            if ($duree < 0) {
                $duree += 1440;
            }

            $totalDureeMinutes += $duree;
        }

        return [
            'seances' => $totalSeances,
            'exercices' => $totalExercices,
            'xp' => $totalXp,
            'dureeMinutes' => $totalDureeMinutes,
        ];
    }

    /**
     * Récupère les séances terminées entre deux dates.
     */
    public function findTermineesBetweenDates(
        $user,
        \DateTimeInterface $debut,
        \DateTimeInterface $fin
    ): array {
        return $this->createQueryBuilder('s')
            ->andWhere('s.idUser = :user')
            ->andWhere('s.heureFin IS NOT NULL')
            ->andWhere('s.date >= :debut')
            ->andWhere('s.date < :fin')
            ->setParameter('user', $user)
            ->setParameter('debut', $debut)
            ->setParameter('fin', $fin)
            ->orderBy('s.date', 'ASC')
            ->getQuery()
            ->getResult();
    }


    /**
     * Compte les séances terminées selon les filtres.
     */
    public function countFilteredTerminees(
        $user,
        ?\DateTimeInterface $dateDebut,
        ?int $muscleId
    ): int {
        $qb = $this->createQueryBuilder('s')
            ->select('COUNT(DISTINCT s.id)')
            ->leftJoin('s.muscleSeances', 'ms')
            ->andWhere('s.idUser = :user')
            ->andWhere('s.heureFin IS NOT NULL')
            ->setParameter('user', $user);

        if ($dateDebut !== null) {
            $qb->andWhere('s.date >= :dateDebut')
                ->setParameter('dateDebut', $dateDebut);
        }

        if ($muscleId !== null) {
            $qb->andWhere('IDENTITY(ms.idMuscleReference) = :muscleId')
                ->setParameter('muscleId', $muscleId);
        }

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    /**
     * Récupère les séances terminées selon les filtres avec pagination.
     */
    public function findFilteredTerminees(
        $user,
        ?\DateTimeInterface $dateDebut,
        ?int $muscleId,
        string $ordre,
        int $page,
        int $limit
    ): array {
        $qb = $this->createQueryBuilder('s')
            ->select('DISTINCT s')
            ->leftJoin('s.muscleSeances', 'ms')
            ->andWhere('s.idUser = :user')
            ->andWhere('s.heureFin IS NOT NULL')
            ->setParameter('user', $user);

        if ($dateDebut !== null) {
            $qb->andWhere('s.date >= :dateDebut')
                ->setParameter('dateDebut', $dateDebut);
        }

        if ($muscleId !== null) {
            $qb->andWhere('IDENTITY(ms.idMuscleReference) = :muscleId')
                ->setParameter('muscleId', $muscleId);
        }

        $ordre = strtoupper($ordre) === 'ASC' ? 'ASC' : 'DESC';

        return $qb
            ->orderBy('s.date', $ordre)
            ->addOrderBy('s.id', $ordre)
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

}
