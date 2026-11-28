<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use App\Repository\RangRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


class ClassementController extends AbstractController
{
    #[Route('/classement', name: 'app_classement')]
    public function index(
        UserRepository $userRepository,
        RangRepository $rangRepository
    ): Response {

        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        // Utilisateurs visibles et non bannis
        $users = $userRepository->findBy(
            [
                'visible' => true,
                'banni' => false,
            ],
            [
                'xp' => 'DESC',
            ]
        );

        // Rangs classés du plus faible au plus élevé
        $rangs = $rangRepository->findBy(
            [],
            [
                'ordre' => 'ASC',
            ]
        );

        // Rang actuel et prochain rang du joueur connecté
        $rangActuel = null;
        $rangSuivant = null;

        foreach ($rangs as $rang) {
            if ($user->getXp() >= $rang->getXpMin()) {
                $rangActuel = $rang;
            } elseif ($rangSuivant === null) {
                $rangSuivant = $rang;
            }
        }

        // Position du joueur connecté
        $positionClassement = null;

        foreach ($users as $index => $joueur) {
            if ($joueur->getId() === $user->getId()) {
                $positionClassement = $index + 1;
                break;
            }
        }

        // Construction du classement
        $classement = [];

        foreach ($users as $index => $joueur) {

            // Recherche du rang du joueur
            $rangUtilisateur = null;

            foreach ($rangs as $rang) {
                if ($joueur->getXp() >= $rang->getXpMin()) {
                    $rangUtilisateur = $rang;
                } else {
                    break;
                }
            }

            // Récupération des badges
            $badgesPublics = [];

            foreach ($joueur->getBadges() as $badge) {
                $badgesPublics[] = [
                    'nom' => $badge->getNom(),
                    'description' => $badge->getDescription(),
                    'icone' => $badge->getIcone(),
                ];
            }

            // Données du classement et de la modale
            $classement[] = [
                'user' => $joueur,
                'rang' => $rangUtilisateur,

                'profilPublic' => [
                    'username' => $joueur->getUsername(),
                    'xp' => $joueur->getXp(),
                    'position' => $index + 1,

                    'rangNom' => $rangUtilisateur
                        ? $rangUtilisateur->getNom()
                        : 'Sans rang',

                    'rangCouleur' => $rangUtilisateur
                        ? $rangUtilisateur->getCouleur()
                        : '#00bfff',

                    'rangIcone' => $rangUtilisateur
                        ? $rangUtilisateur->getIcone()
                        : null,

                    'nombreSeances' => count($joueur->getSeances()),
                    'nombreBadges' => count($badgesPublics),
                    'badges' => $badgesPublics,
                ],
            ];
        }

        return $this->render('classement/classement.html.twig', [
            'user' => $user,
            'rang' => $rangActuel,
            'rangSuivant' => $rangSuivant,
            'positionClassement' => $positionClassement,
            'classement' => $classement,
        ]);
    }
}
