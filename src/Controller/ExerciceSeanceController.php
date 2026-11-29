<?php

namespace App\Controller;

use App\Entity\Seance;
use App\Entity\User;
use App\Entity\MuscleSeance;
use App\Entity\ExerciceSeance;
use App\Repository\ExerciceReferenceRepository;
use App\Service\RecordService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ExerciceSeanceController extends AbstractController
{
    #[Route(
        '/seance/{id}/muscle/{muscleId}/add-exercice',
        name: 'app_seance_add_exercice',
        methods: ['POST']
    )]
    public function addExercice(
        Seance $seance,
        int $muscleId,
        Request $request,
        EntityManagerInterface $entityManager,
        ExerciceReferenceRepository $exerciceReferenceRepository
    ): Response {

        $user = $this->getUser();

        if (!$user instanceof User || $seance->getIdUser() !== $user) {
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
            throw $this->createNotFoundException(
                'Groupe musculaire introuvable.'
            );
        }

        if ($muscleSeance->getIdSeance() !== $seance) {
            throw $this->createAccessDeniedException();
        }

        $exerciceId = $request->request->get('exercice');

        if (!$exerciceId) {
            return $this->redirectToRoute('app_seance_add', [
                'id' => $seance->getId()
            ]);
        }

        $exerciceReference = $exerciceReferenceRepository->find($exerciceId);

        if (!$exerciceReference) {
            throw $this->createNotFoundException(
                'Exercice introuvable.'
            );
        }

        if (
            $exerciceReference->getIdMuscleReference()
            !== $muscleSeance->getIdMuscleReference()
        ) {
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
        '/seance/{id}/exercice/{exerciceId}/delete',
        name: 'app_seance_delete_exercice',
        methods: ['POST']
    )]
    public function deleteExercice(
        Seance $seance,
        int $exerciceId,
        EntityManagerInterface $entityManager,
        RecordService $recordService
    ): Response {

        $user = $this->getUser();

        if (!$user instanceof User || $seance->getIdUser() !== $user) {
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
            throw $this->createNotFoundException(
                'Exercice introuvable.'
            );
        }

        $muscleSeance = $exerciceSeance->getIdMuscleSeance();

        if (
            !$muscleSeance
            || $muscleSeance->getIdSeance() !== $seance
        ) {
            throw $this->createAccessDeniedException();
        }

        // On conserve la référence avant de supprimer l'exercice
        $reference = $exerciceSeance->getIdExerciceReference();

        // Suppression des séries
        foreach ($exerciceSeance->getSeries() as $serie) {
            $entityManager->remove($serie);
        }

        // Suppression de l'exercice
        $entityManager->remove($exerciceSeance);

        $entityManager->flush();

        // Recalcul des records après suppression
        if ($reference) {
            $recordService->recalculerRecords($reference, $user);
        }

        $this->addFlash('success', 'Exercice supprimé.');

        return $this->redirectToRoute('app_seance_add', [
            'id' => $seance->getId()
        ]);
    }
}
