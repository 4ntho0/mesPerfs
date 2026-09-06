<?php

namespace App\Controller;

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

        // Récupère les utilisateurs visibles et non bannis
        $users = $userRepository->findBy(
            [
                'visible' => true,
                'banni' => false,
            ],
            [
                'xp' => 'DESC',
            ]
        );

        // Récupère les rangs du plus faible au plus élevé
        $rangs = $rangRepository->findBy(
            [],
            [
                'ordre' => 'ASC',
            ]
        );

        $classement = [];

        foreach ($users as $user) {

            $rangUtilisateur = null;

            foreach ($rangs as $rang) {

                if ($user->getXp() >= $rang->getXpMin()) {
                    $rangUtilisateur = $rang;
                } else {
                    break;
                }
            }

            $classement[] = [
                'user' => $user,
                'rang' => $rangUtilisateur,
            ];
        }

        return $this->render('classement/classement.html.twig', [
            'classement' => $classement,
        ]);
    }
}