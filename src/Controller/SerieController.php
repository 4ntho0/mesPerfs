<?php

namespace App\Controller;

use App\Entity\Seance;
use App\Entity\User;
use App\Entity\Serie;
use App\Entity\ExerciceSeance;
use App\Repository\PrRepository;
use App\Service\RecordService;
use App\Service\SeanceXpService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SerieController extends AbstractController
{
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
        SeanceXpService $xpService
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
                'Exercice de séance introuvable.'
            );
        }

        $muscleSeance = $exerciceSeance->getIdMuscleSeance();

        if (!$muscleSeance || $muscleSeance->getIdSeance() !== $seance) {
            throw $this->createAccessDeniedException();
        }

        $repetition = $request->request->get('repetition');
        $poids = $request->request->get('poids');

        if ($repetition === null || $poids === null) {
            $this->addFlash('error', 'Veuillez renseigner les répétitions et le poids.');

            return $this->redirectToRoute('app_seance_add', [
                'id' => $seance->getId()
            ]);
        }

        $repetition = (int) $repetition;
        $poids = (float) str_replace(',', '.', (string) $poids);

        if ($repetition <= 0 || !is_finite($poids) || $poids < 0) {
            $this->addFlash('error', 'Les valeurs de la série sont invalides.');

            return $this->redirectToRoute('app_seance_add', [
                'id' => $seance->getId()
            ]);
        }

        // Création de la série
        $serie = new Serie();

        $serie->setOrdre(
            $exerciceSeance->getSeries()->count() + 1
        );

        $serie->setRepetition($repetition);
        $serie->setPoids($poids);

        $exerciceSeance->addSeries($serie);

        // Le service gère les records et les XP
        $xpService->attribuerXpSerie($serie, $user);

        return $this->redirectToRoute('app_seance_add', [
            'id' => $seance->getId()
        ]);
    }

    #[Route(
        '/seance/{id}/exercice/{exerciceId}/serie/{serieId}/delete',
        name: 'app_seance_delete_serie',
        methods: ['POST']
    )]
    public function deleteSerie(
        Seance $seance,
        int $exerciceId,
        int $serieId,
        Request $request,
        EntityManagerInterface $entityManager,
        RecordService $recordService,
        SeanceXpService $xpService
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

        if (!$this->isCsrfTokenValid(
            'delete_serie_' . $serieId,
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException(
                'Jeton CSRF invalide.'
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

        if (!$muscleSeance || $muscleSeance->getIdSeance() !== $seance) {
            throw $this->createNotFoundException(
                'Exercice introuvable dans cette séance.'
            );
        }

        $serie = $entityManager
            ->getRepository(Serie::class)
            ->find($serieId);

        if (!$serie || $serie->getIdExercice() !== $exerciceSeance) {
            throw $this->createNotFoundException(
                'Série introuvable dans cet exercice.'
            );
        }

        $reference = $exerciceSeance->getIdExerciceReference();

        // Suppression de la série
        $exerciceSeance->removeSeries($serie);
        $entityManager->remove($serie);

        // Recalcul des XP de l'exercice
        $xpService->recalculerXpExercice($exerciceSeance);

        $entityManager->flush();

        // Recalcul des records personnels et du champion
        if ($reference) {
            $recordService->recalculerRecords($reference, $user);
        }

        $this->addFlash('success', 'Série supprimée.');

        return $this->redirectToRoute('app_seance_add', [
            'id' => $seance->getId()
        ]);
    }
}
