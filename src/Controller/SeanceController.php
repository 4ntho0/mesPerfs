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
     * Liste des séances du joueur
     */
    #[Route('/seances', name: 'app_seances')]
    public function index(
        SeanceRepository $seanceRepository,
        Request $request,
        PlayerHeaderService $playerHeaderService
    ): Response {

        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        $limit = 10;

        $page = max(1, $request->query->getInt('page', 1));

        $totalSeances = $seanceRepository->countByUser($user);

        $totalPages = max(1, (int) ceil($totalSeances / $limit));

        $page = min($page, $totalPages);

        $seances = $seanceRepository->findPaginatedByUser(
            $user,
            $page,
            $limit
        );

        $stats = $seanceRepository->getStatsByUser($user);

        $headerData = $playerHeaderService->getHeaderData($user);

        return $this->render(
            'seance/index.html.twig',
            array_merge([
                'user' => $user,
                'seances' => $seances,
                'page' => $page,
                'totalPages' => $totalPages,
                'totalSeances' => $totalSeances,
                'stats' => $stats,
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
