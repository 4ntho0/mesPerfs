<?php

namespace App\Controller;

use App\Entity\Seance;
use App\Entity\User;
use App\Repository\MuscleReferenceRepository;
use App\Repository\SeanceRepository;
use App\Service\PlayerHeaderService;
use App\Service\SeanceXpService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SeanceController extends AbstractController
{
    /**
     * Créer une nouvelle séance
     */
    #[Route('/seance/new', name: 'app_seance_new', methods: ['GET'])]
    public function new(
        EntityManagerInterface $entityManager
    ): Response {

        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        $seance = new Seance();

        $seance->setIdUser($user);
        $seance->setDate(new \DateTime());
        $seance->setHeureDebut(new \DateTime());
        $seance->setHeureFin(null);
        $seance->setXpGagnee(0);

        $entityManager->persist($seance);
        $entityManager->flush();

        return $this->redirectToRoute('app_seance_add', [
            'id' => $seance->getId()
        ]);
    }

    /**
     * Afficher une séance en cours
     */
    #[Route('/seance/{id}/add', name: 'app_seance_add')]
    public function add(
        Seance $seance,
        MuscleReferenceRepository $muscleReferenceRepository,
        PlayerHeaderService $playerHeaderService
    ): Response {

        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        if ($seance->getIdUser() !== $user) {
            throw $this->createAccessDeniedException();
        }

        $muscles = $muscleReferenceRepository->findAll();

        $headerData = $playerHeaderService->getHeaderData($user);

        return $this->render(
            'seance/add.seance.html.twig',
            array_merge([
                'seance' => $seance,
                'muscles' => $muscles,
                'user' => $user,
            ], $headerData)
        );
    }

    
/**
 * Clôturer une séance et attribuer les XP
 */
#[Route('/seance/{id}/finish', name: 'app_seance_finish', methods: ['POST'])]
public function finish(
    Seance $seance,
    SeanceXpService $xpService
): Response {

    $user = $this->getUser();

    if (!$user instanceof User || $seance->getIdUser() !== $user) {
        throw $this->createAccessDeniedException();
    }

    // Évite de terminer deux fois la même séance
    if ($seance->getHeureFin() !== null) {
        return $this->redirectToRoute('app_home');
    }

    // Le service calcule et attribue les XP
    $xpService->cloturerSeance($seance, $user);

    $this->addFlash('success', 'Séance terminée ! XP gagnés.');

    return $this->redirectToRoute('app_home');
}


    /**
     * Liste des séances du joueur
     */
    #[Route('/seances', name: 'app_seances')]
    public function index(
        SeanceRepository $seanceRepository,
        Request $request,
        PlayerHeaderService $playerHeaderService
    ): Response {

        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        $limit = 10;

        $page = max(1, $request->query->getInt('page', 1));

        $totalSeances = $seanceRepository->countByUser($user);

        $totalPages = max(1, (int) ceil($totalSeances / $limit));

        $page = min($page, $totalPages);

        $seances = $seanceRepository->findPaginatedByUser(
            $user,
            $page,
            $limit
        );

        $stats = $seanceRepository->getStatsByUser($user);

        $headerData = $playerHeaderService->getHeaderData($user);

        return $this->render(
            'seance/index.html.twig',
            array_merge([
                'user' => $user,
                'seances' => $seances,
                'page' => $page,
                'totalPages' => $totalPages,
                'totalSeances' => $totalSeances,
                'stats' => $stats,
            ], $headerData)
        );
    }

    /**
     * Consulter une séance passée
     */
    #[Route('/seance/{id}/view', name: 'app_seance_view')]
    public function view(
        Seance $seance,
        PlayerHeaderService $playerHeaderService
    ): Response {

        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        if ($seance->getIdUser() !== $user) {
            throw $this->createAccessDeniedException();
        }

        $headerData = $playerHeaderService->getHeaderData($user);

        return $this->render(
            'seance/view.html.twig',
            array_merge([
                'seance' => $seance,
                'user' => $user,
            ], $headerData)
        );
    }
}
