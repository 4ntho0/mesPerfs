<?php

namespace App\Controller\Admin;

use App\Entity\ExerciceReference;
use App\Repository\ExerciceReferenceRepository;
use App\Repository\MuscleReferenceRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/exercices')]
#[IsGranted('ROLE_ADMIN')]
class ExerciceController extends AbstractController
{
    #[Route('', name: 'admin_exercices', methods: ['GET'])]
    public function index(
        Request $request,
        ExerciceReferenceRepository $exerciceRepository
    ): Response {
        $search = trim((string) $request->query->get('q', ''));

        $qb = $exerciceRepository->createQueryBuilder('e')
            ->leftJoin('e.idMuscleReference', 'm')
            ->addSelect('m');

        if ($search !== '') {
            $qb->andWhere(
                'LOWER(e.nom) LIKE :search OR LOWER(m.nom) LIKE :search'
            )
                ->setParameter('search', '%' . mb_strtolower($search) . '%');
        }

        $exercices = $qb
            ->orderBy('m.nom', 'ASC')
            ->addOrderBy('e.nom', 'ASC')
            ->getQuery()
            ->getResult();

        $totalMusclesCouverts = (int) $exerciceRepository
            ->createQueryBuilder('e')
            ->select('COUNT(DISTINCT m.id)')
            ->join('e.idMuscleReference', 'm')
            ->getQuery()
            ->getSingleScalarResult();
            
        return $this->render('admin/exercice/index.html.twig', [
            'exercices' => $exercices,
            'search' => $search,
            'totalExercices' => $exerciceRepository->count([]),
            'totalMusclesCouverts' => $totalMusclesCouverts,
        ]);
    }

    #[Route('/nouveau', name: 'admin_exercice_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        MuscleReferenceRepository $muscleRepository,
        UserRepository $userRepository
    ): Response {
        $exercice = new ExerciceReference();

        if ($request->isMethod('POST')) {
            if (
                !$this->isCsrfTokenValid(
                    'exercice_form',
                    $request->request->get('_token')
                )
            ) {
                throw $this->createAccessDeniedException();
            }

            $erreur = $this->remplirExercice(
                $exercice,
                $request,
                $muscleRepository,
                $userRepository
            );

            if ($erreur !== null) {
                $this->addFlash('error', $erreur);
            } else {
                $entityManager->persist($exercice);
                $entityManager->flush();

                $this->addFlash('success', 'Exercice ajouté avec succès.');

                return $this->redirectToRoute('admin_exercices');
            }
        }

        return $this->render('admin/exercice/form.html.twig', [
            'exercice' => $exercice,
            'muscles' => $muscleRepository->findBy([], ['nom' => 'ASC']),
            'users' => $userRepository->findBy([], ['username' => 'ASC']),
            'pageTitle' => 'Ajouter un exercice',
        ]);
    }

    #[Route(
        '/{id}/modifier',
        name: 'admin_exercice_edit',
        requirements: ['id' => '\d+'],
        methods: ['GET', 'POST']
    )]
    public function edit(
        ExerciceReference $exercice,
        Request $request,
        EntityManagerInterface $entityManager,
        MuscleReferenceRepository $muscleRepository,
        UserRepository $userRepository
    ): Response {
        if ($request->isMethod('POST')) {
            if (
                !$this->isCsrfTokenValid(
                    'exercice_form',
                    $request->request->get('_token')
                )
            ) {
                throw $this->createAccessDeniedException();
            }

            $erreur = $this->remplirExercice(
                $exercice,
                $request,
                $muscleRepository,
                $userRepository
            );

            if ($erreur !== null) {
                $this->addFlash('error', $erreur);
            } else {
                $entityManager->flush();

                $this->addFlash('success', 'Exercice modifié avec succès.');

                return $this->redirectToRoute('admin_exercices');
            }
        }

        return $this->render('admin/exercice/form.html.twig', [
            'exercice' => $exercice,
            'muscles' => $muscleRepository->findBy([], ['nom' => 'ASC']),
            'users' => $userRepository->findBy([], ['username' => 'ASC']),
            'pageTitle' => 'Modifier un exercice',
        ]);
    }

    #[Route(
        '/{id}/supprimer',
        name: 'admin_exercice_delete',
        requirements: ['id' => '\d+'],
        methods: ['POST']
    )]
    public function delete(
        ExerciceReference $exercice,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        if (
            !$this->isCsrfTokenValid(
                'delete_exercice_' . $exercice->getId(),
                $request->request->get('_token')
            )
        ) {
            throw $this->createAccessDeniedException();
        }

        if (
            $exercice->getExerciceSeances()->count() > 0
            || $exercice->getPrs()->count() > 0
        ) {
            $this->addFlash(
                'error',
                'Impossible de supprimer cet exercice : il est utilisé dans des séances ou associé à des records.'
            );
        } else {
            $entityManager->remove($exercice);
            $entityManager->flush();

            $this->addFlash('success', 'Exercice supprimé avec succès.');
        }

        return $this->redirectToRoute('admin_exercices');
    }

    private function remplirExercice(
        ExerciceReference $exercice,
        Request $request,
        MuscleReferenceRepository $muscleRepository,
        UserRepository $userRepository
    ): ?string {
        $nom = trim((string) $request->request->get('nom'));
        $muscleId = $request->request->get('muscle');
        $championId = $request->request->get('champion');

        if ($nom === '') {
            return 'Le nom de l’exercice est obligatoire.';
        }

        if (!is_scalar($muscleId) || !ctype_digit((string) $muscleId)) {
            return 'Veuillez sélectionner un muscle.';
        }

        $muscle = $muscleRepository->find((int) $muscleId);

        if (!$muscle) {
            return 'Le muscle sélectionné est introuvable.';
        }

        $xpFields = [
            'xpParSerie',
            'xpParExercice',
            'xpParPR',
            'xpParChampion',
        ];

        $xpValues = [];

        foreach ($xpFields as $field) {
            $value = $request->request->get($field);

            if (
                !is_scalar($value)
                || !ctype_digit((string) $value)
            ) {
                return 'Les valeurs d’XP doivent être des nombres entiers positifs ou nuls.';
            }

            $xpValues[$field] = (int) $value;
        }

        $champion = null;

        if ($championId !== null && $championId !== '') {
            if (
                !is_scalar($championId)
                || !ctype_digit((string) $championId)
            ) {
                return 'Le champion sélectionné est invalide.';
            }

            $champion = $userRepository->find((int) $championId);

            if (!$champion) {
                return 'Le champion sélectionné est introuvable.';
            }
        }

        $prChampion = $request->request->get('prChampion');

        if ($prChampion === null || $prChampion === '') {
            $prChampion = null;
        } elseif (!is_scalar($prChampion) || !is_numeric($prChampion) || (float) $prChampion < 0) {
            return 'Le record du champion doit être un nombre positif ou nul.';
        } else {
            $prChampion = (float) $prChampion;
        }

        if ($champion === null) {
            $prChampion = null;
        }

        $exercice
            ->setNom($nom)
            ->setIdMuscleReference($muscle)
            ->setIdChampion($champion)
            ->setPrChampion($prChampion)
            ->setXpParSerie($xpValues['xpParSerie'])
            ->setXpParExercice($xpValues['xpParExercice'])
            ->setXpParPR($xpValues['xpParPR'])
            ->setXpParChampion($xpValues['xpParChampion']);

        return null;
    }
}
