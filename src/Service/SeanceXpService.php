<?php

namespace App\Service;

use App\Entity\ExerciceSeance;
use App\Entity\Pr;
use App\Entity\Serie;
use App\Entity\Seance;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

class SeanceXpService
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    /**
     * Attribue les XP d'une série.
     * Vérifie également les nouveaux records personnels
     * et les nouveaux champions.
     */
    public function attribuerXpSerie(
        Serie $serie,
        User $user
    ): void {

        $exerciceSeance = $serie->getIdExercice();

        if (!$exerciceSeance) {
            throw new \LogicException(
                'La série ne possède aucun exercice.'
            );
        }

        $reference = $exerciceSeance->getIdExerciceReference();

        if (!$reference) {
            throw new \LogicException(
                'La référence de cet exercice est introuvable.'
            );
        }

        $poids = $serie->getPoids();

        // Recherche du record personnel
        $pr = $this->entityManager
            ->getRepository(Pr::class)
            ->findOneBy([
                'idUser' => $user,
                'idExerciceReference' => $reference
            ]);

        $nouveauPr = false;

        if ($pr === null) {

            $pr = new Pr();
            $pr->setIdUser($user);
            $pr->setIdExerciceReference($reference);
            $pr->setPoids($poids);
            $pr->setDate(new \DateTime());

            $this->entityManager->persist($pr);

            $nouveauPr = true;

        } elseif ($poids > $pr->getPoids()) {

            $pr->setPoids($poids);
            $pr->setDate(new \DateTime());

            $nouveauPr = true;
        }

        // Recherche du champion global
        $nouveauChampion = false;

        if (
            $reference->getPrChampion() === null
            || $poids > $reference->getPrChampion()
        ) {

            $reference->setIdChampion($user);
            $reference->setPrChampion($poids);

            $nouveauChampion = true;
        }

        // Calcul des XP de la série
        $xpSerie = (int) $reference->getXpParSerie();

        if ($nouveauPr) {
            $xpSerie += (int) $reference->getXpParPR();
        }

        if ($nouveauChampion) {
            $xpSerie += (int) $reference->getXpParChampion();
        }

        $serie->setXpGagnee($xpSerie);

        $this->entityManager->persist($serie);

        // Mise à jour des XP de l'exercice
        $this->recalculerXpExercice($exerciceSeance);

        $this->entityManager->flush();
    }

    /**
     * Recalcule les XP d'un exercice à partir de ses séries.
     *
     * La série exclue est utile lors d'une suppression,
     * avant que Doctrine ait réellement supprimé la ligne.
     */
    public function recalculerXpExercice(
        ExerciceSeance $exerciceSeance,
        ?Serie $serieExclue = null
    ): int {

        $reference = $exerciceSeance->getIdExerciceReference();

        $xpTotal = $reference
            ? (int) $reference->getXpParExercice()
            : 0;

        foreach ($exerciceSeance->getSeries() as $serie) {

            if ($serie === $serieExclue) {
                continue;
            }

            $xpTotal += (int) $serie->getXpGagnee();
        }

        $exerciceSeance->setXpGagnee($xpTotal);

        return $xpTotal;
    }
    /**
 * Clôture automatiquement une séance après 24 heures.
 * Les XP des exercices sont conservés, sans bonus de fin de séance.
 */
public function cloturerAutomatiquement(Seance $seance): int
{
    if ($seance->getHeureFin() !== null) {
        throw new \LogicException(
            'Cette séance est déjà terminée.'
        );
    }

    $user = $seance->getIdUser();

    if (!$user) {
        throw new \LogicException(
            'Cette séance ne possède aucun utilisateur.'
        );
    }

    $xpTotal = 0;

    foreach ($seance->getMuscleSeances() as $muscleSeance) {

        foreach ($muscleSeance->getExerciceSeances() as $exerciceSeance) {

            $xpTotal += $this->recalculerXpExercice(
                $exerciceSeance
            );
        }
    }

    // Heure de fin : une heure après le début
    $heureFin = clone $seance->getHeureDebut();
    $heureFin->modify('+1 hour');

    $seance->setHeureFin($heureFin);
    $seance->setXpGagnee($xpTotal);
    $seance->setClotureeAutomatiquement(true);

    // Attribution des XP au joueur
    $user->setXp($user->getXp() + $xpTotal);

    $this->entityManager->flush();

    return $xpTotal;
}
    /**
     * Vérifie qu'une séance contient au moins un groupe musculaire,
     * un exercice et une série.
     */
    public function estSeanceComplete(Seance $seance): bool
    {
        $nombreMuscles = 0;
        $nombreExercices = 0;
        $nombreSeries = 0;

        foreach ($seance->getMuscleSeances() as $muscleSeance) {

            $nombreMuscles++;

            foreach ($muscleSeance->getExerciceSeances() as $exerciceSeance) {

                $nombreExercices++;

                $nombreSeries += $exerciceSeance->getSeries()->count();
            }
        }

        return $nombreMuscles > 0
            && $nombreExercices > 0
            && $nombreSeries > 0;
    }
    /**
     * Clôture une séance et attribue les XP au joueur.
     */
    public function cloturerSeance(
        Seance $seance,
        User $user
    ): int {

        if ($seance->getHeureFin() !== null) {
            throw new \LogicException(
                'Cette séance est déjà terminée.'
            );
        }

        if (!$this->estSeanceComplete($seance)) {
            throw new \LogicException(
                'Impossible de terminer une séance vide ou incomplète.'
            );
        }

        $xpExercices = 0;

        foreach ($seance->getMuscleSeances() as $muscleSeance) {

            foreach ($muscleSeance->getExerciceSeances() as $exerciceSeance) {

                $xpExercices += $this->recalculerXpExercice(
                    $exerciceSeance
                );
            }
        }

        // Bonus de fin de séance
        $xpSeance = $xpExercices + 10;

        // Enregistrement de la clôture
        $seance->setHeureFin(new \DateTime());
        $seance->setXpGagnee($xpSeance);

        // Attribution au joueur
        $user->setXp(
            $user->getXp() + $xpSeance
        );

        $this->entityManager->flush();

        return $xpSeance;
    }
}
