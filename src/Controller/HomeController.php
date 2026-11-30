<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\SeanceRepository;
use App\Service\PlayerHeaderService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        SeanceRepository $seanceRepository,
        PlayerHeaderService $playerHeaderService
    ): Response {

        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        // Données du joueur pour le header
        $headerData = $playerHeaderService->getHeaderData($user);

        // Séance actuellement en cours
        $seanceEnCours = $seanceRepository
            ->findSeanceEnCoursByUser($user);

        // Statistiques de la semaine
        $statsSemaine = $seanceRepository
            ->getStatsSemaineByUser($user);

        // Cinq dernières séances terminées
        $seances = $seanceRepository->findDernieresTerminees($user);

        // Préparation des durées des séances
        $dernieresSeances = [];

        foreach ($seances as $seance) {

            $debut = $seance->getHeureDebut();
            $fin = $seance->getHeureFin();

            $duree = 0;

            if ($debut !== null && $fin !== null) {

                $debutMinutes = ((int) $debut->format('H') * 60)
                    + (int) $debut->format('i');

                $finMinutes = ((int) $fin->format('H') * 60)
                    + (int) $fin->format('i');

                $duree = $finMinutes - $debutMinutes;

                // Gestion des séances passant minuit
                if ($duree < 0) {
                    $duree += 1440;
                }
            }

            $dernieresSeances[] = [
                'seance' => $seance,
                'duree' => $duree,
            ];
        }

        return $this->render('home.html.twig', array_merge(
            $headerData,
            [
                'user' => $user,
                'seanceEnCours' => $seanceEnCours,
                'statsSemaine' => $statsSemaine,
                'dernieresSeances' => $dernieresSeances,
            ]
        ));
    }
}
