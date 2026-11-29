<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\RangRepository;
use App\Service\PlayerHeaderService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RangController extends AbstractController
{
    #[Route('/rangs', name: 'app_rangs')]
    public function index(
        RangRepository $rangRepository,
        PlayerHeaderService $playerHeaderService
    ): Response {

        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        // Récupération des données du joueur
        $headerData = $playerHeaderService->getHeaderData($user);
        $rangActuel = $headerData['rang'];

        // Récupération des rangs dans l'ordre
        $rangs = $rangRepository->createQueryBuilder('r')
    ->andWhere('r.nom != :nom')
    ->setParameter('nom', 'Non Classé')
    ->orderBy('r.ordre', 'ASC')
    ->getQuery()
    ->getResult();

        // Regroupement des rangs par catégorie
        $rangsParCategorie = [];

        foreach ($rangs as $rang) {
            $nom = trim($rang->getNom());

            // Retire le chiffre romain final : I, II, III...
            $categorie = preg_replace(
                '/\s+(?:I{1,3}|IV|VI{0,3}|IX|V|X)$/u',
                '',
                $nom
            );

            if (!$categorie) {
                $categorie = $nom;
            }

            $rangsParCategorie[$categorie][] = $rang;
        }

        return $this->render('rang/rangs.html.twig', array_merge(
            $headerData,
            [
                'user' => $user,
                'rangsParCategorie' => $rangsParCategorie,
                'rangActuel' => $rangActuel,
            ]
        ));
    }
}
