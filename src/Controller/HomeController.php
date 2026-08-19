<?php

namespace App\Controller;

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

        return $this->render('home.html.twig', [
            'user' => $user,
            'rang' => $rang,
        ]);
    }
}