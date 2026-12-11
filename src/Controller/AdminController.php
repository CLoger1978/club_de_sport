<?php

namespace App\Controller;

use App\Entity\Team;
use App\Entity\User;
use App\Form\AdminUserType;
use App\Form\ImportType;
use App\Form\TeamType;
use App\Repository\TeamRepository;
use App\Repository\UserRepository;
use App\Service\ImportService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
final class AdminController extends AbstractController
{
    #[Route('/utilisateurs', name: 'app_admin_users', methods: ['GET'])]
    public function users(UserRepository $userRepository): Response
    {
        return $this->render('admin/users.html.twig', [
            'users' => $userRepository->findBy([], ['nom' => 'ASC', 'prenom' => 'ASC']),
        ]);
    }

    #[Route('/import', name: 'app_admin_import', methods: ['GET', 'POST'])]
    public function import(Request $request, ImportService $importService): Response
    {
        $form = $this->createForm(ImportType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $file = $form->get('fichier')->getData();
            if (!$file instanceof \Symfony\Component\HttpFoundation\File\UploadedFile) {
                $this->addFlash('error', 'Sélectionnez un fichier à importer.');

                return $this->redirectToRoute('app_admin_import', [], Response::HTTP_SEE_OTHER);
            }

            try {
                $result = $importService->import($file, $form->get('type')->getData());
            } catch (\InvalidArgumentException $exception) {
                $this->addFlash('error', $exception->getMessage());

                return $this->redirectToRoute('app_admin_import', [], Response::HTTP_SEE_OTHER);
            }

            $this->addFlash('success', sprintf(
                'Import terminé : %d élément(s) créé(s), %d mis à jour.',
                $result['created'],
                $result['updated'],
            ));

            if ($result['credentials'] !== []) {
                $this->addFlash('temporary_credentials', $result['credentials']);
            }

            return $this->redirectToRoute('app_admin_import', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/import.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/utilisateur/{id}/modifier', name: 'app_admin_user_edit', methods: ['GET', 'POST'])]
    public function editUser(
        Request $request,
        User $user,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher,
    ): Response {
        $form = $this->createForm(AdminUserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $newPassword = $form->get('nouveauMotDePasse')->getData();
            if ($newPassword !== null && $newPassword !== '') {
                $user->setPassword($passwordHasher->hashPassword($user, $newPassword));
            }

            $entityManager->flush();

            $this->addFlash('success', 'Les informations du compte ont été mises à jour.');

            return $this->redirectToRoute('app_admin_users', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/edit_user.html.twig', [
            'user' => $user,
            'form' => $form,
        ]);
    }

    #[Route('/equipes', name: 'app_admin_teams', methods: ['GET'])]
    public function teams(TeamRepository $teamRepository): Response
    {
        return $this->render('admin/teams.html.twig', [
            'teams' => $teamRepository->findBy([], ['nom' => 'ASC']),
        ]);
    }

    #[Route('/equipe/nouvelle', name: 'app_admin_team_new', methods: ['GET', 'POST'])]
    public function newTeam(Request $request, EntityManagerInterface $entityManager): Response
    {
        $team = new Team();
        $form = $this->createForm(TeamType::class, $team);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($team);
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_teams', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/edit_team.html.twig', [
            'team' => $team,
            'form' => $form,
        ]);
    }

    #[Route('/equipe/{id}/modifier', name: 'app_admin_team_edit', methods: ['GET', 'POST'])]
    public function editTeam(Request $request, Team $team, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(TeamType::class, $team);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_teams', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/edit_team.html.twig', [
            'team' => $team,
            'form' => $form,
        ]);
    }

    #[Route('/equipe/{id}/supprimer', name: 'app_admin_team_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function deleteTeam(
        Request $request,
        Team $team,
        UserRepository $userRepository,
        EntityManagerInterface $entityManager,
    ): Response {
        if (!$this->isCsrfTokenValid('delete-team-'.$team->getId(), $request->getPayload()->getString('_token'))) {
            $this->addFlash('error', 'La demande de suppression de l’équipe n’est pas valide.');

            return $this->redirectToRoute('app_admin_teams', [], Response::HTTP_SEE_OTHER);
        }

        foreach ($userRepository->findBy(['equipe' => $team]) as $user) {
            $user->setEquipe(null);
        }

        $entityManager->remove($team);
        $entityManager->flush();

        $this->addFlash('success', 'L’équipe a été supprimée. Les sportifs concernés ne sont plus assignés à une équipe.');

        return $this->redirectToRoute('app_admin_teams', [], Response::HTTP_SEE_OTHER);
    }
}
