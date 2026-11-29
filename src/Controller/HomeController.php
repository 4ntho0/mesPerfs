<?php

namespace App\Controller;

use App\Entity\Rang;
use App\Entity\User;
use App\Repository\UserRepository;
use App\Repository\RangRepository;
use App\Repository\SeanceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        RangRepository $rangRepository,
        SeanceRepository $seanceRepository,
        UserRepository $userRepository
    ): Response {

        $user = $this->getUser();

        if (!($user instanceof User)) {
            return $this->redirectToRoute('app_login');
        }

        $rang = $rangRepository->findByXp($user->getXp());

        $rangSuivant = $this->getRangSuivant(
            $rang,
            $rangRepository
        );
        // Calcul de la position dans le classement général
        $usersClasses = $userRepository->findBy(
            [
                'visible' => true,
                'banni' => false,
            ],
            [
                'xp' => 'DESC',
            ]
        );

        $positionClassement = null;

        foreach ($usersClasses as $index => $userClasse) {
            if ($userClasse->getId() === $user->getId()) {
                $positionClassement = $index + 1;
                break;
            }
        }

        // Récupération des 5 dernières séances terminées
        $seances = $seanceRepository->findDernieresTerminees($user);

        // Récupération de la séance en cours
$seanceEnCours = $seanceRepository->findSeanceEnCoursByUser($user);

        // Préparation des données pour l'affichage
        $dernieresSeances = [];

        foreach ($seances as $seance) {

            $debut = $seance->getHeureDebut();
            $fin = $seance->getHeureFin();

            // Calcul de la durée en minutes
            $debutMinutes = ((int) $debut->format('H') * 60)
                + (int) $debut->format('i');

            $finMinutes = ((int) $fin->format('H') * 60)
                + (int) $fin->format('i');

            // Gestion d'une séance qui dépasse minuit
            if ($finMinutes < $debutMinutes) {
                $finMinutes += 1440;
            }

            $duree = $finMinutes - $debutMinutes;

            $dernieresSeances[] = [
                'seance' => $seance,
                'duree' => $duree,
            ];
        }

        return $this->render('home.html.twig', [
    'user' => $user,
    'positionClassement' => $positionClassement,
    'rang' => $rang,
    'rangSuivant' => $rangSuivant,
    'dernieresSeances' => $dernieresSeances,
    'seanceEnCours' => $seanceEnCours,
]);
    }

    public function getRangSuivant(
        Rang $rang,
        RangRepository $rangRepository
    ): ?Rang {
        return $rangRepository->createQueryBuilder('r')
            ->where('r.xpMin > :xpMin')
            ->setParameter('xpMin', $rang->getXpMin())
            ->orderBy('r.xpMin', 'ASC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    
}