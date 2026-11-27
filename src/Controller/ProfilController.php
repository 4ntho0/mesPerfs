<?php

namespace App\Controller;

use App\Entity\Rang;
use App\Entity\User;
use App\Form\UserType;
use App\Repository\RangRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProfilController extends AbstractController
{
    #[Route('/profile', name: 'app_profile')]
    public function index(
        RangRepository $rangRepository,
        UserRepository $userRepository
    ): Response {

        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        // Récupération du rang actuel
        $rang = $rangRepository->findByXp($user->getXp());

        // Récupération du rang suivant
        $rangSuivant = null;

        if ($rang !== null) {
            $rangSuivant = $this->getRangSuivant(
                $rang,
                $rangRepository
            );
        }

        // Calcul de la position dans le classement général
        $usersClasses = $userRepository->findBy(
            [
                'visible' => true,
                'banni' => false,
            ],
            [
                'xp' => 'DESC',
            ]
        );

        $positionClassement = null;

        foreach ($usersClasses as $index => $userClasse) {
            if ($userClasse->getId() === $user->getId()) {
                $positionClassement = $index + 1;
                break;
            }
        }

        return $this->render('profil/profil.html.twig', [
            'user' => $user,
            'rang' => $rang,
            'rangSuivant' => $rangSuivant,
            'positionClassement' => $positionClassement,
        ]);
    }

    private function getRangSuivant(
        Rang $rang,
        RangRepository $rangRepository
    ): ?Rang {
        return $rangRepository->createQueryBuilder('r')
            ->where('r.xpMin > :xpMin')
            ->setParameter('xpMin', $rang->getXpMin())
            ->orderBy('r.xpMin', 'ASC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }


    #[Route('/profile/edit', name: 'app_profile_edit')]
    public function edit(
        Request $request,
        EntityManagerInterface $entityManager,
        RangRepository $rangRepository,
        UserRepository $userRepository
    ): Response {

        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        // Récupération du rang actuel
        $rang = $rangRepository->findByXp($user->getXp());

        // Récupération du rang suivant
        $rangSuivant = null;

        if ($rang !== null) {
            $rangSuivant = $this->getRangSuivant(
                $rang,
                $rangRepository
            );
        }

        // Calcul de la position dans le classement général
        $usersClasses = $userRepository->findBy(
            [
                'visible' => true,
                'banni' => false,
            ],
            [
                'xp' => 'DESC',
            ]
        );

        $positionClassement = null;

        foreach ($usersClasses as $index => $userClasse) {
            if ($userClasse->getId() === $user->getId()) {
                $positionClassement = $index + 1;
                break;
            }
        }

        // Formulaire de modification
        $form = $this->createForm(UserType::class, $user);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_profile');
        }

        return $this->render('profil/edit.html.twig', [
            'user' => $user,
            'rang' => $rang,
            'rangSuivant' => $rangSuivant,
            'positionClassement' => $positionClassement,
            'form' => $form,
        ]);
    }

}
