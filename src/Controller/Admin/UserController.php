<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/utilisateurs')]
#[IsGranted('ROLE_ADMIN')]
class UserController extends AbstractController
{
    #[Route('', name: 'admin_users', methods: ['GET'])]
    public function index(
        Request $request,
        UserRepository $userRepository
    ): Response {
        $search = trim((string) $request->query->get('q', ''));

        $qb = $userRepository->createQueryBuilder('u');

        if ($search !== '') {
            $qb->andWhere(
                'LOWER(u.username) LIKE :search
                OR LOWER(u.nom) LIKE :search
                OR LOWER(u.prenom) LIKE :search'
            )
                ->setParameter('search', '%' . mb_strtolower($search) . '%');
        }

        $users = $qb
            ->orderBy('u.dateInscription', 'DESC')
            ->getQuery()
            ->getResult();

        return $this->render('admin/user/index.html.twig', [
            'users' => $users,
            'search' => $search,
            'totalUsers' => $userRepository->count([]),
            'bannedUsers' => $userRepository->count(['banni' => true]),
        ]);
    }

    #[Route('/{id}/bannir', name: 'admin_user_toggle_ban', methods: ['POST'])]
    public function toggleBan(
        User $user,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        if ($user === $this->getUser()) {
            $this->addFlash('error', 'Tu ne peux pas modifier ton propre statut.');
            return $this->redirectToRoute('admin_users');
        }

        if (
            !$this->isCsrfTokenValid(
                'toggle_ban_' . $user->getId(),
                $request->request->get('_token')
            )
        ) {
            throw $this->createAccessDeniedException('Jeton de sécurité invalide.');
        }

        $user->setBanni(!$user->isBanni());

        $entityManager->flush();

        $this->addFlash(
            'success',
            $user->isBanni()
            ? 'Utilisateur banni avec succès.'
            : 'Utilisateur débanni avec succès.'
        );

        return $this->redirectToRoute('admin_users');
    }

    #[Route('/{id}/admin', name: 'admin_user_toggle_role', methods: ['POST'])]
    public function toggleAdmin(
        User $user,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        if ($user === $this->getUser()) {
            $this->addFlash('error', 'Tu ne peux pas modifier ton propre rôle.');
            return $this->redirectToRoute('admin_users');
        }

        if (
            !$this->isCsrfTokenValid(
                'toggle_admin_' . $user->getId(),
                $request->request->get('_token')
            )
        ) {
            throw $this->createAccessDeniedException('Jeton de sécurité invalide.');
        }

        $roles = $user->getRoles();

        if (in_array('ROLE_ADMIN', $roles, true)) {
            $roles = array_diff($roles, ['ROLE_ADMIN']);
            $message = 'Rôle administrateur retiré.';
        } else {
            $roles[] = 'ROLE_ADMIN';
            $message = 'Rôle administrateur attribué.';
        }

        // ROLE_USER est ajouté automatiquement par getRoles().
        $user->setRoles(array_values(array_diff($roles, ['ROLE_USER'])));

        $entityManager->flush();

        $this->addFlash('success', $message);

        return $this->redirectToRoute('admin_users');
    }


    #[Route('/{id}', name: 'admin_user_show', methods: ['GET'])]
    public function show(
        User $user,
        \App\Repository\SeanceRepository $seanceRepository
    ): Response {
        // Récupération des 10 dernières séances
        $dernieresSeances = $seanceRepository->findBy(
            ['idUser' => $user],
            ['date' => 'DESC'],
            10
        );

        return $this->render('admin/user/show.html.twig', [
            'user' => $user,
            'dernieresSeances' => $dernieresSeances,
            'totalSeances' => $user->getSeances()->count(),
            'totalBadges' => $user->getBadges()->count(),
            'totalRecords' => $user->getPrs()->count(),
        ]);
    }

}
