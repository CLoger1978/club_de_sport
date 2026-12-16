<?php

namespace App\Controller;

use App\Entity\Groupe;
use App\Entity\User;
use App\Form\AdminUserType;
use App\Form\ImportType;
use App\Form\GroupeType;
use App\Repository\GroupeRepository;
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

    #[Route('/utilisateur/nouveau', name: 'app_admin_user_new', methods: ['GET', 'POST'])]
    public function newUser(
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher,
    ): Response {
        $user = (new User())->setRoles(['ROLE_USER']);
        $form = $this->createForm(AdminUserType::class, $user, ['is_new' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setPassword($passwordHasher->hashPassword($user, $form->get('nouveauMotDePasse')->getData()));
            $entityManager->persist($user);
            $entityManager->flush();

            $this->addFlash('success', 'Le compte utilisateur a été créé.');

            return $this->redirectToRoute('app_admin_users', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/edit_user.html.twig', [
            'user' => $user,
            'form' => $form,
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

    #[Route('/groupes', name: 'app_admin_groups', methods: ['GET'])]
    public function groups(GroupeRepository $groupeRepository, UserRepository $userRepository): Response
    {
        $groups = $groupeRepository->findBy([], ['nom' => 'ASC']);
        $users = $userRepository->findBy([], ['nom' => 'ASC', 'prenom' => 'ASC']);
        $membersByGroup = [];
        $usersWithoutGroup = [];

        foreach ($groups as $groupe) {
            $membersByGroup[$groupe->getId()] = [];
        }
        foreach ($users as $user) {
            $groupe = $user->getGroupe();
            if ($groupe === null) {
                $usersWithoutGroup[] = $user;
                continue;
            }
            $membersByGroup[$groupe->getId()][] = $user;
        }

        return $this->render('admin/groups.html.twig', [
            'groups' => $groups,
            'membersByGroup' => $membersByGroup,
            'usersWithoutGroup' => $usersWithoutGroup,
        ]);
    }

    #[Route('/groupe/nouveau', name: 'app_admin_group_new', methods: ['GET', 'POST'])]
    public function newGroup(Request $request, EntityManagerInterface $entityManager): Response
    {
        $groupe = new Groupe();
        $form = $this->createForm(GroupeType::class, $groupe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($groupe);
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_groups', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/edit_group.html.twig', [
            'groupe' => $groupe,
            'form' => $form,
        ]);
    }

    #[Route('/groupe/{id}/modifier', name: 'app_admin_group_edit', methods: ['GET', 'POST'])]
    public function editGroup(Request $request, Groupe $groupe, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(GroupeType::class, $groupe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_groups', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/edit_group.html.twig', [
            'groupe' => $groupe,
            'form' => $form,
        ]);
    }

    #[Route('/groupe/{id}/supprimer', name: 'app_admin_group_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function deleteGroup(
        Request $request,
        Groupe $groupe,
        UserRepository $userRepository,
        EntityManagerInterface $entityManager,
    ): Response {
        if (!$this->isCsrfTokenValid('delete-group-'.$groupe->getId(), $request->getPayload()->getString('_token'))) {
            $this->addFlash('error', 'La demande de suppression du groupe n’est pas valide.');

            return $this->redirectToRoute('app_admin_groups', [], Response::HTTP_SEE_OTHER);
        }

        foreach ($userRepository->findBy(['groupe' => $groupe]) as $user) {
            $user->setGroupe(null);
        }

        $entityManager->remove($groupe);
        $entityManager->flush();

        $this->addFlash('success', 'Le groupe a été supprimé. Les sportifs concernés ne sont plus assignés à un groupe.');

        return $this->redirectToRoute('app_admin_groups', [], Response::HTTP_SEE_OTHER);
    }
}
