<?php

namespace App\Controller;

use App\Repository\RangRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RangController extends AbstractController
{
    #[Route('/rangs', name: 'app_rangs')]
    public function index(
        RangRepository $rangRepository
    ): Response {

        $rangs = $rangRepository->findBy(
            [],
            ['ordre' => 'ASC']
        );

        return $this->render('rang/rangs.html.twig', [
            'rangs' => $rangs,
        ]);
    }
}