<?php

namespace App\Controller;

use App\Entity\Seance;
use App\Entity\User;
use App\Entity\MuscleSeance;
use App\Entity\ExerciceSeance;
use App\Entity\Serie;
use App\Service\RecordService;
use App\Repository\MuscleReferenceRepository;
use App\Repository\SeanceRepository;
use App\Service\PlayerHeaderService;
use App\Service\SeanceXpService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SeanceController extends AbstractController
{
    /**
     * Créer une nouvelle séance
     */
    #[Route('/seance/new', name: 'app_seance_new', methods: ['GET'])]
    public function new(
        EntityManagerInterface $entityManager
    ): Response {

        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        $seance = new Seance();

        $seance->setIdUser($user);
        $seance->setDate(new \DateTime());
        $seance->setHeureDebut(new \DateTime());
        $seance->setHeureFin(null);
        $seance->setXpGagnee(0);

        $entityManager->persist($seance);
        $entityManager->flush();

        return $this->redirectToRoute('app_seance_add', [
            'id' => $seance->getId()
        ]);
    }

    /**
     * Afficher une séance en cours
     */
    #[Route('/seance/{id}/add', name: 'app_seance_add')]
    public function add(
        Seance $seance,
        MuscleReferenceRepository $muscleReferenceRepository,
        PlayerHeaderService $playerHeaderService
    ): Response {

        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        if ($seance->getIdUser() !== $user) {
            throw $this->createAccessDeniedException();
        }

        $muscles = $muscleReferenceRepository->findAll();

        $headerData = $playerHeaderService->getHeaderData($user);

        return $this->render(
            'seance/add.seance.html.twig',
            array_merge([
                'seance' => $seance,
                'muscles' => $muscles,
                'user' => $user,
            ], $headerData)
        );
    }


    /**
     * Clôturer une séance et attribuer les XP
     */
    #[Route('/seance/{id}/finish', name: 'app_seance_finish', methods: ['POST'])]
    public function finish(
        Seance $seance,
        SeanceXpService $xpService
    ): Response {

        $user = $this->getUser();

        if (!$user instanceof User || $seance->getIdUser() !== $user) {
            throw $this->createAccessDeniedException();
        }

        // Évite de terminer deux fois la même séance
        if ($seance->getHeureFin() !== null) {
            $this->addFlash('error', 'Cette séance est déjà terminée.');

            return $this->redirectToRoute('app_home');
        }

        // Vérification du contenu de la séance
        if (!$xpService->estSeanceComplete($seance)) {
            $this->addFlash(
                'error',
                'Impossible de terminer cette séance : ajoute au moins un groupe musculaire, un exercice et une série.'
            );

            return $this->redirectToRoute('app_seance_add', [
                'id' => $seance->getId()
            ]);
        }

        // Attribution des XP et clôture
        $xpService->cloturerSeance($seance, $user);

        $this->addFlash('success', 'Séance terminée ! XP gagnés.');

        return $this->redirectToRoute('app_home');
    }
    /**
     * Annuler une séance en cours
     */
    #[Route('/seance/{id}/cancel', name: 'app_seance_cancel', methods: ['POST'])]
    public function cancel(
        Seance $seance,
        Request $request,
        EntityManagerInterface $entityManager,
        RecordService $recordService
    ): Response {

        $user = $this->getUser();

        // Vérification de l'utilisateur
        if (!$user instanceof User || $seance->getIdUser() !== $user) {
            throw $this->createAccessDeniedException();
        }

        // Vérification du token CSRF
        if (
            !$this->isCsrfTokenValid(
                'cancel_seance_' . $seance->getId(),
                $request->request->get('_token')
            )
        ) {
            throw $this->createAccessDeniedException('Token CSRF invalide.');
        }

        // Empêcher l'annulation d'une séance déjà terminée
        if ($seance->getHeureFin() !== null) {
            $this->addFlash('error', 'Impossible d’annuler une séance déjà terminée.');

            return $this->redirectToRoute('app_home');
        }

        // Récupérer les références des exercices concernés
        $references = [];

        foreach ($seance->getMuscleSeances() as $muscleSeance) {

            foreach ($muscleSeance->getExerciceSeances() as $exerciceSeance) {

                $reference = $exerciceSeance->getIdExerciceReference();

                if ($reference !== null) {
                    $references[spl_object_id($reference)] = $reference;
                }

                // Supprimer toutes les séries
                foreach ($exerciceSeance->getSeries() as $serie) {
                    $entityManager->remove($serie);
                }

                // Supprimer l'exercice
                $entityManager->remove($exerciceSeance);
            }

            // Supprimer le groupe musculaire
            $entityManager->remove($muscleSeance);
        }

        // Supprimer la séance
        $entityManager->remove($seance);

        // Appliquer les suppressions en base de données
        $entityManager->flush();

        // Recalculer les records personnels et les champions
        foreach ($references as $reference) {
            $recordService->recalculerRecords($reference, $user);
        }

        $this->addFlash('success', 'Séance annulée et supprimée.');

        return $this->redirectToRoute('app_home');
    }

   
    /**
     * Historique des séances du joueur
     */
    #[Route('/seances', name: 'app_seances')]
        public function index(
        SeanceRepository $seanceRepository,
        MuscleReferenceRepository $muscleReferenceRepository,
        Request $request,
        PlayerHeaderService $playerHeaderService
        ): Response {

        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        
        // -----------------------------------------
        // 1. RÉCUPÉRATION DES FILTRES
        // -----------------------------------------

        $periode = $request->query->get('periode', 'tout');
        $muscleParam = $request->query->get('muscle', '');
        $ordre = $request->query->get('ordre', 'DESC');

        // Sécuriser les valeurs reçues
        if (!in_array($periode, ['tout', '7', '30', 'annee'], true)) {
            $periode = 'tout';
        }

        if (!in_array($ordre, ['ASC', 'DESC'], true)) {
            $ordre = 'DESC';
        }

        $muscleId = null;

        if (is_string($muscleParam) && ctype_digit($muscleParam) && (int) $muscleParam > 0) {
            $muscleId = (int) $muscleParam;
        }

        // Date de début selon la période
        $dateDebut = match ($periode) {
            '7' => new \DateTimeImmutable('-6 days midnight'),
            '30' => new \DateTimeImmutable('-29 days midnight'),
            'annee' => new \DateTimeImmutable('first day of January this year'),
            default => null,
        };

        // -----------------------------------------
        // 2. PAGINATION AVEC FILTRES
        // -----------------------------------------

        $limit = 10;
        $page = max(1, $request->query->getInt('page', 1));

        $totalSeances = $seanceRepository->countFilteredTerminees(
            $user,
            $dateDebut,
            $muscleId
        );

        $totalPages = max(1, (int) ceil($totalSeances / $limit));
        $page = min($page, $totalPages);

        $seances = $seanceRepository->findFilteredTerminees(
            $user,
            $dateDebut,
            $muscleId,
            $ordre,
            $page,
            $limit
        );

        // Liste des muscles disponibles
        $musclesDisponibles = $muscleReferenceRepository->findAll();


        // -----------------------------------------
        // 2. STATISTIQUES GLOBALES
        // -----------------------------------------

        $stats = $seanceRepository->getStatsTermineesByUser($user);

        // -----------------------------------------
        // 3. SÉLECTION DU MOIS
        // -----------------------------------------

        $moisParam = $request->query->get('mois');

        $moisSelectionne = null;

        if (
            is_string($moisParam)
            && preg_match('/^\d{4}-\d{2}$/', $moisParam)
        ) {
            $dateCandidate = \DateTimeImmutable::createFromFormat(
                '!Y-m',
                $moisParam
            );

            if (
                $dateCandidate !== false
                && $dateCandidate->format('Y-m') === $moisParam
            ) {
                $moisSelectionne = $dateCandidate;
            }
        }

        // Par défaut : mois actuel
        if ($moisSelectionne === null) {
            $moisSelectionne = new \DateTimeImmutable('first day of this month');
        }

        $debutMois = $moisSelectionne->setTime(0, 0, 0);

        $finMois = $debutMois->modify('+1 month');

        // -----------------------------------------
        // 4. SÉANCES DU MOIS POUR LE CALENDRIER
        // -----------------------------------------

        $seancesDuMois = $seanceRepository->findTermineesBetweenDates(
            $user,
            $debutMois,
            $finMois
        );

        // Nombre de séances par jour
        $seancesParJour = [];

        foreach ($seancesDuMois as $seance) {

            $jour = $seance->getDate()->format('Y-m-d');

            if (!isset($seancesParJour[$jour])) {
                $seancesParJour[$jour] = 0;
            }

            $seancesParJour[$jour]++;
        }

        // -----------------------------------------
        // 5. CONSTRUCTION DU CALENDRIER
        // -----------------------------------------

        $nombreJours = (int) $debutMois->format('t');

        // 0 = lundi, 6 = dimanche
        $decalageDebut = (int) $debutMois->format('N') - 1;

        $joursCalendrier = [];

        for ($i = 0; $i < $decalageDebut; $i++) {
            $joursCalendrier[] = null;
        }

        for ($jour = 1; $jour <= $nombreJours; $jour++) {

            $dateJour = $debutMois->setDate(
                (int) $debutMois->format('Y'),
                (int) $debutMois->format('m'),
                $jour
            );

            $dateCle = $dateJour->format('Y-m-d');

            $joursCalendrier[] = [
                'numero' => $jour,
                'date' => $dateCle,
                'nombreSeances' => $seancesParJour[$dateCle] ?? 0,
                'entraine' => isset($seancesParJour[$dateCle]),
            ];
        }

        // Compléter la dernière semaine
        while (count($joursCalendrier) % 7 !== 0) {
            $joursCalendrier[] = null;
        }

        // -----------------------------------------
        // 6. NAVIGATION ENTRE LES MOIS
        // -----------------------------------------

        $moisPrecedent = $debutMois
            ->modify('-1 month')
            ->format('Y-m');

        $moisSuivant = $debutMois
            ->modify('+1 month')
            ->format('Y-m');

        $moisActuel = (new \DateTimeImmutable('first day of this month'))
            ->format('Y-m');

        // -----------------------------------------
        // 7. EN-TÊTE DU JOUEUR
        // -----------------------------------------

        $headerData = $playerHeaderService->getHeaderData($user);

        return $this->render(
            'seance/index.html.twig',
            array_merge([
                'user' => $user,

                // Historique
                'seances' => $seances,
                'page' => $page,
                'totalPages' => $totalPages,
                'totalSeances' => $totalSeances,

                // Statistiques
                'stats' => $stats,

                // Calendrier
                'moisSelectionne' => $debutMois,
                'moisPrecedent' => $moisPrecedent,
                'moisSuivant' => $moisSuivant,
                'moisActuel' => $moisActuel,
                'joursCalendrier' => $joursCalendrier,
                'seancesParJour' => $seancesParJour,
                'nombreJours' => $nombreJours,
                'seancesDuMois' => $seancesDuMois,

                // Filtres de l'historique
                'periode' => $periode,
                'muscleSelectionne' => $muscleId,
                'ordre' => $ordre,
                'musclesDisponibles' => $musclesDisponibles,

            ], $headerData)
        );
    }


    /**
     * Consulter une séance passée
     */
    #[Route('/seance/{id}/view', name: 'app_seance_view')]
    public function view(
        Seance $seance,
        PlayerHeaderService $playerHeaderService
    ): Response {

        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        if ($seance->getIdUser() !== $user) {
            throw $this->createAccessDeniedException();
        }

        $headerData = $playerHeaderService->getHeaderData($user);

        return $this->render(
            'seance/view.html.twig',
            array_merge([
                'seance' => $seance,
                'user' => $user,
            ], $headerData)
        );
    }
}
