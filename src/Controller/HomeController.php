<?php

namespace App\Controller;

use App\Entity\Rang;
use App\Repository\RangRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(RangRepository $rangRepository): Response
    {
        /** @var \App\Entity\User $user */
        $user = $this->getUser();

        $rang = $rangRepository->findByXp($user->getXp());

        $rangSuivant = $this->getRangSuivant($rang, $rangRepository);

        return $this->render('home.html.twig', [
            'user' => $user,
            'rang' => $rang,
            'rangSuivant' => $rangSuivant,
        ]);
    }

    public function getRangSuivant(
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
}