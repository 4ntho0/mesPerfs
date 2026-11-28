<?php

namespace App\Controller;

use App\Entity\Seance;
use App\Service\PlayerHeaderService;
use App\Entity\MuscleSeance;
use App\Entity\ExerciceSeance;
use App\Entity\Serie;
use App\Entity\Pr;
use App\Entity\User;
use App\Repository\UserRepository;
use App\Repository\RangRepository;
use App\Entity\MuscleReference;
use App\Entity\ExerciceReference;
use App\Repository\PrRepository;
use App\Repository\MuscleReferenceRepository;
use App\Repository\ExerciceReferenceRepository;
use App\Repository\SeanceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SeanceController extends AbstractController
{
    #[Route('/seance/new', name: 'app_seance_new')]
    public function new(
        EntityManagerInterface $entityManager
    ): Response {
        $user = $this->getUser();

        if (!$user) {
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


    #[Route('/seance/{id}/add', name: 'app_seance_add')]
    public function add(
        Seance $seance,
        MuscleReferenceRepository $muscleReferenceRepository
    ): Response {

        if ($seance->getIdUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $muscles = $muscleReferenceRepository->findAll();

        return $this->render('seance/add.seance.html.twig', [
            'seance' => $seance,
            'muscles' => $muscles,
        ]);
    }

    #[Route('/seance/{id}/add-muscle', name: 'app_seance_add_muscle', methods: ['POST'])]
    public function addMuscle(
        Seance $seance,
        Request $request,
        MuscleReferenceRepository $muscleReferenceRepository,
        EntityManagerInterface $entityManager
    ): Response {

        // Vérifie que la séance appartient bien à l'utilisateur connecté
        if ($seance->getIdUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        // Vérifie que la séance n'est pas terminée
        if ($seance->getHeureFin() !== null) {
            throw $this->createAccessDeniedException(
                'Cette séance est déjà terminée.'
            );
        }

        $muscleId = $request->request->get('muscle');

        if (!$muscleId) {
            return $this->redirectToRoute('app_seance_add', [
                'id' => $seance->getId()
            ]);
        }

        $muscleReference = $muscleReferenceRepository->find($muscleId);

        if (!$muscleReference) {
            throw $this->createNotFoundException(
                'Muscle introuvable.'
            );
        }

        $muscleSeance = new MuscleSeance();

        $muscleSeance->setIdSeance($seance);
        $muscleSeance->setIdMuscleReference($muscleReference);

        // Détermine automatiquement l'ordre
        $ordre = $seance->getMuscleSeances()->count() + 1;

        $muscleSeance->setOrdre($ordre);

        $entityManager->persist($muscleSeance);
        $entityManager->flush();

        return $this->redirectToRoute('app_seance_add', [
            'id' => $seance->getId()
        ]);
    }

    #[Route('/seance/{id}/muscle/{muscleId}/add-exercice', name: 'app_seance_add_exercice', methods: ['POST'])]
    public function addExercice(
        Seance $seance,
        int $muscleId,
        Request $request,
        EntityManagerInterface $entityManager,
        ExerciceReferenceRepository $exerciceReferenceRepository
    ): Response {

        if ($seance->getIdUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($seance->getHeureFin() !== null) {
            throw $this->createAccessDeniedException(
                'Cette séance est déjà terminée.'
            );
        }

        $muscleSeance = $entityManager
            ->getRepository(MuscleSeance::class)
            ->find($muscleId);

        if (!$muscleSeance) {
            throw $this->createNotFoundException('Groupe musculaire introuvable.');
        }

        $exerciceId = $request->request->get('exercice');

        $exerciceReference = $exerciceReferenceRepository->find($exerciceId);

        if (!$exerciceReference) {
            throw $this->createNotFoundException('Exercice introuvable.');
        }

        // Vérifie que l'exercice appartient bien au muscle
        if ($exerciceReference->getIdMuscleReference() !== $muscleSeance->getIdMuscleReference()) {
            throw $this->createAccessDeniedException();
        }

        $exerciceSeance = new ExerciceSeance();

        $exerciceSeance->setIdMuscleSeance($muscleSeance);
        $exerciceSeance->setIdExerciceReference($exerciceReference);

        $ordre = $muscleSeance->getExerciceSeances()->count() + 1;

        $exerciceSeance->setOrdre($ordre);
        $exerciceSeance->setXpGagnee(0);

        $entityManager->persist($exerciceSeance);
        $entityManager->flush();

        return $this->redirectToRoute('app_seance_add', [
            'id' => $seance->getId()
        ]);
    }

    #[Route(
        '/seance/{id}/exercice/{exerciceId}/add-serie',
        name: 'app_seance_add_serie',
        methods: ['POST']
    )]
    public function addSerie(
        Seance $seance,
        int $exerciceId,
        Request $request,
        EntityManagerInterface $entityManager,
        PrRepository $prRepository
    ): Response {

        $user = $this->getUser();

        // Vérifie que la séance appartient à l'utilisateur
        if ($seance->getIdUser() !== $user) {
            throw $this->createAccessDeniedException();
        }

        // Vérifie que la séance n'est pas terminée
        if ($seance->getHeureFin() !== null) {
            throw $this->createAccessDeniedException(
                'Cette séance est déjà terminée.'
            );
        }

        // Récupère l'exercice de séance
        $exerciceSeance = $entityManager
            ->getRepository(ExerciceSeance::class)
            ->find($exerciceId);

        if (!$exerciceSeance) {
            throw $this->createNotFoundException(
                'Exercice de séance introuvable.'
            );
        }

        // Vérifie que l'exercice appartient bien à cette séance
        if (
            $exerciceSeance->getIdMuscleSeance()->getIdSeance() !== $seance
        ) {
            throw $this->createAccessDeniedException();
        }

        // Récupération des données du formulaire
        $repetition = $request->request->get('repetition');
        $poids = $request->request->get('poids');

        if ($repetition === null || $poids === null) {
            return $this->redirectToRoute('app_seance_add', [
                'id' => $seance->getId()
            ]);
        }

        $repetition = (int) $repetition;
        $poids = (float) $poids;

        // Vérification des valeurs
        if ($repetition <= 0 || $poids < 0) {
            return $this->redirectToRoute('app_seance_add', [
                'id' => $seance->getId()
            ]);
        }

        // Récupère l'exercice de référence
        $exerciceReference = $exerciceSeance->getIdExerciceReference();

        /*
         * ==========================================================
         * 1. RECHERCHE DU PR PERSONNEL
         * ==========================================================
         */

        $pr = $prRepository->findByUserAndExercice(
            $user,
            $exerciceReference
        );

        $nouveauPr = false;

        // Aucun PR existant
        if ($pr === null) {

            $pr = new Pr();

            $pr->setIdUser($user);
            $pr->setIdExerciceReference($exerciceReference);
            $pr->setPoids($poids);
            $pr->setDate(new \DateTime());

            $entityManager->persist($pr);

            $nouveauPr = true;

            // Nouveau poids supérieur au PR actuel
        } elseif ($poids > $pr->getPoids()) {

            $pr->setPoids($poids);
            $pr->setDate(new \DateTime());

            $nouveauPr = true;
        }


        /*
         * ==========================================================
         * 2. RECHERCHE DU CHAMPION
         * ==========================================================
         */

        $nouveauChampion = false;

        if (
            $exerciceReference->getPrChampion() === null
            || $poids > $exerciceReference->getPrChampion()
        ) {
            $nouveauChampion = true;

            $exerciceReference->setIdChampion($user);
            $exerciceReference->setPrChampion((int) $poids);
        }


        /*
         * ==========================================================
         * 3. CRÉATION DE LA SÉRIE
         * ==========================================================
         */

        $serie = new Serie();

        $ordre = $exerciceSeance->getSeries()->count() + 1;

        $serie->setOrdre($ordre);
        $serie->setRepetition($repetition);
        $serie->setPoids($poids);

        $exerciceSeance->addSeries($serie);


        /*
         * ==========================================================
         * 4. CALCUL XP DE LA SÉRIE
         * ==========================================================
         *
         * Base :
         * + XP par série
         *
         * Bonus :
         * + XP par PR si nouveau PR
         * + XP par Champion si nouveau Champion
         */

        $xpSerie = $exerciceReference->getXpParSerie();

        if ($nouveauPr) {
            $xpSerie += $exerciceReference->getXpParPR();
        }

        if ($nouveauChampion) {
            $xpSerie += $exerciceReference->getXpParChampion();
        }

        $serie->setXpGagnee($xpSerie);

        $entityManager->persist($serie);


        /*
         * ==========================================================
         * 5. CALCUL XP TOTAL DE L'EXERCICE
         * ==========================================================
         *
         * XP de l'exercice =
         * somme des XP de toutes les séries
         * + XP bonus de l'exercice
         */

        $xpExercice = $exerciceReference->getXpParExercice();

        foreach ($exerciceSeance->getSeries() as $serieExistante) {
            $xpExercice += $serieExistante->getXpGagnee();
        }

        $exerciceSeance->setXpGagnee($xpExercice);


        /*
         * ==========================================================
         * 6. SAUVEGARDE
         * ==========================================================
         */

        $entityManager->flush();

        return $this->redirectToRoute('app_seance_add', [
            'id' => $seance->getId()
        ]);

    }
    #[Route('/seance/{id}/finish', name: 'app_seance_finish', methods: ['POST'])]
    public function finish(
        Seance $seance,
        EntityManagerInterface $entityManager
    ): Response {

        $user = $this->getUser();

        if ($seance->getIdUser() !== $user) {
            throw $this->createAccessDeniedException();
        }

        // Évite de terminer deux fois la même séance
        if ($seance->getHeureFin() !== null) {
            return $this->redirectToRoute('app_home');
        }

        /*
         * Calcul de l'XP des exercices
         */
        $xpExercices = 0;

        foreach ($seance->getMuscleSeances() as $muscleSeance) {

            foreach ($muscleSeance->getExerciceSeances() as $exerciceSeance) {

                /*
                 * L'XP de l'exercice =
                 * somme des XP de ses séries
                 * + XP propre à l'exercice
                 */

                $xpExercice = $exerciceSeance
                    ->getIdExerciceReference()
                    ->getXpParExercice();

                foreach ($exerciceSeance->getSeries() as $serie) {
                    $xpExercice += $serie->getXpGagnee();
                }

                $exerciceSeance->setXpGagnee($xpExercice);

                $xpExercices += $xpExercice;
            }
        }

        /*
         * Bonus de fin de séance
         */
        $xpSeance = $xpExercices + 10;

        /*
         * Termine la séance
         */
        $seance->setHeureFin(new \DateTime());

        $seance->setXpGagnee($xpSeance);

        /*
         * Ajoute l'XP au User
         */
        $user->setXp(
            $user->getXp() + $xpSeance
        );

        $entityManager->flush();

        return $this->redirectToRoute('app_home');
    }



    #[Route('/seances', name: 'app_seances')]
    public function index(
        SeanceRepository $seanceRepository,
        Request $request,
        PlayerHeaderService $playerHeaderService
    ): Response {
        $user = $this->getUser();

        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        // Configuration de la pagination
        $limit = 3;

        $page = max(1, $request->query->getInt('page', 1));

        // Nombre total de séances
        $totalSeances = $seanceRepository->countByUser($user);

        // Nombre total de pages
        $totalPages = max(1, (int) ceil($totalSeances / $limit));

        // Empêche de demander une page inexistante
        $page = min($page, $totalPages);

        // Récupération des séances de la page actuelle
        $seances = $seanceRepository->findPaginatedByUser(
            $user,
            $page,
            $limit
        );

        // Récupération des statistiques globales
        $stats = $seanceRepository->getStatsByUser($user);
        $headerData = $playerHeaderService->getHeaderData($user);
        return $this->render('seance/index.html.twig', array_merge([
    'user' => $user,
    'seances' => $seances,
    'page' => $page,
    'totalPages' => $totalPages,
    'totalSeances' => $totalSeances,
    'stats' => $stats,
], $headerData));
    }




    #[Route('/seance/{id}/view', name: 'app_seance_view')]
public function view(
    Seance $seance,
    PlayerHeaderService $playerHeaderService
): Response {

    $user = $this->getUser();

    if (!$user instanceof User) {
        return $this->redirectToRoute('app_login');
    }

    // Vérification de propriété
    if ($seance->getIdUser() !== $user) {
        throw $this->createAccessDeniedException();
    }

    // Récupération des informations de l'en-tête
    $headerData = $playerHeaderService->getHeaderData($user);

    return $this->render('seance/view.html.twig', array_merge([
        'seance' => $seance,
        'user' => $user,
    ], $headerData));
}

}