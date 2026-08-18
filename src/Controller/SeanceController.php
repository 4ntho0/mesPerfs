<?php

namespace App\Controller;

use App\Entity\Seance;
use App\Entity\MuscleSeance;
use App\Entity\ExerciceSeance;
use App\Entity\Serie;
use App\Entity\MuscleReference;
use App\Entity\ExerciceReference;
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

    #[Route('/seance/{id}/exercice/{exerciceId}/add-serie', name: 'app_seance_add_serie', methods: ['POST'])]
    public function addSerie(
        Seance $seance,
        int $exerciceId,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {

        if ($seance->getIdUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($seance->getHeureFin() !== null) {
            throw $this->createAccessDeniedException(
                'Cette séance est déjà terminée.'
            );
        }

        $exerciceSeance = $entityManager
            ->getRepository(ExerciceSeance::class)
            ->find($exerciceId);

        if (!$exerciceSeance) {
            throw $this->createNotFoundException('Exercice de séance introuvable.');
        }

        $repetition = $request->request->get('repetition');
        $poids = $request->request->get('poids');

        if ($repetition === null || $poids === null) {
            return $this->redirectToRoute('app_seance_add', [
                'id' => $seance->getId()
            ]);
        }

        $serie = new Serie();

        $serie->setIdExercice($exerciceSeance);

        $ordre = $exerciceSeance->getSeries()->count() + 1;

        $serie->setOrdre($ordre);
        $serie->setRepetition((int) $repetition);
        $serie->setPoids((float) $poids);

        $entityManager->persist($serie);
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

        if ($seance->getIdUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        // Évite de terminer deux fois la même séance
        if ($seance->getHeureFin() !== null) {
            return $this->redirectToRoute('app_home');
        }

        $seance->setHeureFin(new \DateTime());

        // Pour l'instant
        $seance->setXpGagnee(0);

        $entityManager->flush();

        return $this->redirectToRoute('app_home');
    }
}