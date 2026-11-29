<?php

namespace App\Controller;

use App\Entity\Seance;
use App\Entity\User;
use App\Entity\MuscleSeance;
use App\Repository\MuscleReferenceRepository;
use App\Service\RecordService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MuscleSeanceController extends AbstractController
{
    #[Route(
        '/seance/{id}/add-muscle',
        name: 'app_seance_add_muscle',
        methods: ['POST']
    )]
    public function addMuscle(
        Seance $seance,
        Request $request,
        MuscleReferenceRepository $muscleReferenceRepository,
        EntityManagerInterface $entityManager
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

        if (
            !$this->isCsrfTokenValid(
                'add_muscle_' . $seance->getId(),
                $request->request->get('_token')
            )
        ) {
            throw $this->createAccessDeniedException(
                'Jeton CSRF invalide.'
            );
        }

        $muscleId = $request->request->get('muscle');

        if (!$muscleId) {
            return $this->redirectToRoute('app_seance_add', [
                'id' => $seance->getId()
            ]);
        }

        // Récupération du groupe musculaire
        $muscleReference = $muscleReferenceRepository->find($muscleId);

        if (!$muscleReference) {
            throw $this->createNotFoundException(
                'Muscle introuvable.'
            );
        }

        // Vérification des doublons dans cette séance
        $muscleDejaAjoute = $entityManager
            ->getRepository(MuscleSeance::class)
            ->findOneBy([
                'idSeance' => $seance,
                'idMuscleReference' => $muscleReference
            ]);

        if ($muscleDejaAjoute) {
            $this->addFlash(
                'error',
                'Ce groupe musculaire est déjà présent dans cette séance.'
            );

            return $this->redirectToRoute('app_seance_add', [
                'id' => $seance->getId()
            ]);
        }

        // Création du groupe musculaire
        $muscleSeance = new MuscleSeance();

        $muscleSeance->setIdSeance($seance);
        $muscleSeance->setIdMuscleReference($muscleReference);

        $ordre = $seance->getMuscleSeances()->count() + 1;
        $muscleSeance->setOrdre($ordre);

        $entityManager->persist($muscleSeance);
        $entityManager->flush();

        return $this->redirectToRoute('app_seance_add', [
            'id' => $seance->getId()
        ]);
    }

    #[Route(
        '/seance/{id}/muscle/{muscleId}/delete',
        name: 'app_seance_delete_muscle',
        methods: ['POST']
    )]
    public function deleteMuscle(
        Seance $seance,
        int $muscleId,
        Request $request,
        EntityManagerInterface $entityManager,
        RecordService $recordService
    ): Response {

        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        if ($seance->getIdUser() !== $user) {
            throw $this->createAccessDeniedException();
        }

        if ($seance->getHeureFin() !== null) {
            throw $this->createAccessDeniedException(
                'Cette séance est terminée.'
            );
        }

        if (
            !$this->isCsrfTokenValid(
                'delete_muscle_' . $muscleId,
                $request->request->get('_token')
            )
        ) {
            throw $this->createAccessDeniedException(
                'Jeton CSRF invalide.'
            );
        }

        $muscleSeance = $entityManager
            ->getRepository(MuscleSeance::class)
            ->find($muscleId);

        if (!$muscleSeance || $muscleSeance->getIdSeance() !== $seance) {
            throw $this->createNotFoundException(
                'Groupe musculaire introuvable.'
            );
        }

        // Conservation des références avant suppression
        $referencesExercices = [];

        foreach ($muscleSeance->getExerciceSeances() as $exerciceSeance) {

            $reference = $exerciceSeance->getIdExerciceReference();

            if ($reference) {
                $referencesExercices[$reference->getId()] = $reference;
            }

            // Suppression des séries
            foreach ($exerciceSeance->getSeries() as $serie) {
                $entityManager->remove($serie);
            }

            // Suppression de l'exercice
            $entityManager->remove($exerciceSeance);
        }

        // Suppression du groupe musculaire
        $entityManager->remove($muscleSeance);

        $entityManager->flush();

        // Recalcul des records pour chaque exercice concerné
        foreach ($referencesExercices as $reference) {
            $recordService->recalculerRecords($reference, $user);
        }

        $this->addFlash('success', 'Groupe musculaire supprimé.');

        return $this->redirectToRoute('app_seance_add', [
            'id' => $seance->getId()
        ]);
    }
}
