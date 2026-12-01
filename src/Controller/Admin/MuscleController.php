<?php

namespace App\Controller\Admin;

use App\Entity\MuscleReference;
use App\Repository\MuscleReferenceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/muscles')]
#[IsGranted('ROLE_ADMIN')]
class MuscleController extends AbstractController
{
    #[Route('', name: 'admin_muscles', methods: ['GET'])]
    public function index(
        MuscleReferenceRepository $muscleRepository
    ): Response {
        $muscles = $muscleRepository->findBy([], ['nom' => 'ASC']);

        return $this->render('admin/muscle/index.html.twig', [
            'muscles' => $muscles,
            'totalMuscles' => count($muscles),
        ]);
    }

    #[Route('/nouveau', name: 'admin_muscle_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid(
                'muscle_form',
                $request->request->get('_token')
            )) {
                throw $this->createAccessDeniedException();
            }

            $nom = trim((string) $request->request->get('nom'));

            if ($nom === '') {
                $this->addFlash('error', 'Le nom du muscle est obligatoire.');
            } else {
                $muscle = new MuscleReference();
                $muscle->setNom($nom);

                $entityManager->persist($muscle);
                $entityManager->flush();

                $this->addFlash('success', 'Muscle ajouté avec succès.');

                return $this->redirectToRoute('admin_muscles');
            }
        }

        return $this->render('admin/muscle/form.html.twig', [
            'muscle' => null,
            'pageTitle' => 'Ajouter un muscle',
        ]);
    }

    #[Route('/{id}/modifier', name: 'admin_muscle_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(
        MuscleReference $muscle,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid(
                'muscle_form',
                $request->request->get('_token')
            )) {
                throw $this->createAccessDeniedException();
            }

            $nom = trim((string) $request->request->get('nom'));

            if ($nom === '') {
                $this->addFlash('error', 'Le nom du muscle est obligatoire.');
            } else {
                $muscle->setNom($nom);
                $entityManager->flush();

                $this->addFlash('success', 'Muscle modifié avec succès.');

                return $this->redirectToRoute('admin_muscles');
            }
        }

        return $this->render('admin/muscle/form.html.twig', [
            'muscle' => $muscle,
            'pageTitle' => 'Modifier un muscle',
        ]);
    }

    #[Route('/{id}/supprimer', name: 'admin_muscle_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(
        MuscleReference $muscle,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        if (!$this->isCsrfTokenValid(
            'delete_muscle_' . $muscle->getId(),
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException();
        }

        $nombreExercices = $muscle->getExerciceReferences()->count();
        $nombreSeances = $muscle->getMuscleSeances()->count();

        if ($nombreExercices > 0 || $nombreSeances > 0) {
            $this->addFlash(
                'error',
                'Impossible de supprimer ce muscle : il est déjà utilisé dans des exercices ou des séances.'
            );
        } else {
            $entityManager->remove($muscle);
            $entityManager->flush();

            $this->addFlash('success', 'Muscle supprimé avec succès.');
        }

        return $this->redirectToRoute('admin_muscles');
    }
}
