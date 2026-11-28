<?php

namespace App\Service;

use App\Entity\User;
use App\Repository\RangRepository;
use App\Repository\UserRepository;

class PlayerHeaderService
{
    public function __construct(
        private UserRepository $userRepository,
        private RangRepository $rangRepository
    ) {
    }

    public function getHeaderData(User $user): array
    {
        // Récupération des rangs dans l'ordre
        $rangs = $this->rangRepository->findBy(
            [],
            ['ordre' => 'ASC']
        );

        $rangActuel = null;
        $rangSuivant = null;

        foreach ($rangs as $rang) {
            if ($user->getXp() >= $rang->getXpMin()) {
                $rangActuel = $rang;
            } elseif ($rangSuivant === null) {
                $rangSuivant = $rang;
            }
        }

        // Récupération des joueurs visibles et non bannis
        $users = $this->userRepository->findBy(
            [
                'visible' => true,
                'banni' => false,
            ],
            [
                'xp' => 'DESC',
            ]
        );

        // Position du joueur connecté
        $positionClassement = null;

        foreach ($users as $index => $joueur) {
            if ($joueur->getId() === $user->getId()) {
                $positionClassement = $index + 1;
                break;
            }
        }

        return [
            'rang' => $rangActuel,
            'rangSuivant' => $rangSuivant,
            'positionClassement' => $positionClassement,
        ];
    }
}
