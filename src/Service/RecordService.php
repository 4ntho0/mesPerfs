<?php

namespace App\Service;

use App\Entity\ExerciceReference;
use App\Entity\ExerciceSeance;
use App\Entity\Pr;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

class RecordService
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    /**
     * Recalcule le record personnel d'un utilisateur
     * et le champion global d'un exercice.
     */
    public function recalculerRecords(
        ExerciceReference $exerciceReference,
        User $user
    ): void {

        $meilleurPoidsPersonnel = null;
        $dateMeilleurPR = null;

        $meilleurPoidsGlobal = null;
        $championActuel = $exerciceReference->getIdChampion();
        $nouveauChampion = null;

        // Récupération de toutes les séances contenant cet exercice
        $exercicesRestants = $this->entityManager
            ->getRepository(ExerciceSeance::class)
            ->findBy([
                'idExerciceReference' => $exerciceReference
            ]);

        foreach ($exercicesRestants as $exerciceSeance) {

            $muscleSeance = $exerciceSeance->getIdMuscleSeance();

            if (!$muscleSeance || !$muscleSeance->getIdSeance()) {
                continue;
            }

            $seance = $muscleSeance->getIdSeance();
            $proprietaire = $seance->getIdUser();

            foreach ($exerciceSeance->getSeries() as $serie) {

                $poids = $serie->getPoids();

                if ($poids === null) {
                    continue;
                }

                // Record personnel
                if ($proprietaire === $user) {

                    if (
                        $meilleurPoidsPersonnel === null
                        || $poids > $meilleurPoidsPersonnel
                    ) {
                        $meilleurPoidsPersonnel = $poids;
                        $dateMeilleurPR = $seance->getDate();

                    } elseif (
                        $poids == $meilleurPoidsPersonnel
                        && $dateMeilleurPR !== null
                        && $seance->getDate() !== null
                        && $seance->getDate() < $dateMeilleurPR
                    ) {
                        $dateMeilleurPR = $seance->getDate();
                    }
                }

                // Champion global
                if (
                    $meilleurPoidsGlobal === null
                    || $poids > $meilleurPoidsGlobal
                ) {
                    $meilleurPoidsGlobal = $poids;
                    $nouveauChampion = $proprietaire;

                } elseif (
                    $poids == $meilleurPoidsGlobal
                    && $proprietaire === $championActuel
                ) {
                    // En cas d'égalité, on conserve le champion actuel
                    $nouveauChampion = $championActuel;
                }
            }
        }

        // Recherche des PR existants pour cet utilisateur
        $prsExistants = $exerciceReference->getPrs()->filter(
            fn(Pr $pr) => $pr->getIdUser() === $user
        );

        // Mise à jour du record personnel
        if ($meilleurPoidsPersonnel === null) {

            foreach ($prsExistants as $pr) {
                $this->entityManager->remove($pr);
            }

        } else {

            $prPersonnel = $prsExistants->first();

            if (!$prPersonnel) {
                $prPersonnel = new Pr();
                $prPersonnel->setIdUser($user);
                $prPersonnel->setIdExerciceReference($exerciceReference);

                $exerciceReference->addPr($prPersonnel);
            }

            $prPersonnel->setPoids($meilleurPoidsPersonnel);

            if ($dateMeilleurPR !== null) {
                $prPersonnel->setDate(clone $dateMeilleurPR);
            }

            // Suppression d'éventuels doublons
            foreach ($prsExistants as $pr) {
                if ($pr !== $prPersonnel) {
                    $this->entityManager->remove($pr);
                }
            }
        }

        // Mise à jour du champion global
        if ($meilleurPoidsGlobal === null) {

            $exerciceReference->setPrChampion(null);
            $exerciceReference->setIdChampion(null);

        } else {

            $exerciceReference->setPrChampion($meilleurPoidsGlobal);
            $exerciceReference->setIdChampion($nouveauChampion);
        }

        $this->entityManager->flush();
    }
}
