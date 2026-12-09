<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\ResponsibleType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/responsables')]
#[IsGranted('ROLE_ADMIN')]
final class ResponsibleController extends AbstractController
{
    #[Route(
        '',
        name: 'app_admin_responsible_index',
        methods: ['GET']
    )]
    public function index(
        UserRepository $userRepository
    ): Response {
        return $this->render('responsible/index.html.twig', [
            'responsibles' => $userRepository->findBy(
                [],
                ['displayName' => 'ASC']
            ),
        ]);
    }

    #[Route(
        '/ajouter',
        name: 'app_admin_responsible_new',
        methods: ['GET', 'POST']
    )]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        $responsible = new User();

        $form = $this->createForm(
            ResponsibleType::class,
            $responsible,
            ['is_new' => true]
        );

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form
                ->get('plainPassword')
                ->getData();

            $responsible->setPassword(
                $passwordHasher->hashPassword(
                    $responsible,
                    $plainPassword
                )
            );

            $entityManager->persist($responsible);
            $entityManager->flush();

            $this->addFlash(
                'success',
                'Le responsable a été ajouté.'
            );

            return $this->redirectToRoute(
                'app_admin_responsible_index'
            );
        }

        return $this->render('responsible/form.html.twig', [
            'form' => $form,
            'title' => 'Ajouter un responsable',
        ]);
    }

    #[Route(
        '/{id}/modifier',
        name: 'app_admin_responsible_edit',
        requirements: ['id' => '\d+'],
        methods: ['GET', 'POST']
    )]
    public function edit(
        User $responsible,
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        $form = $this->createForm(
            ResponsibleType::class,
            $responsible
        );

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form
                ->get('plainPassword')
                ->getData();

            if (
                is_string($plainPassword) &&
                $plainPassword !== ''
            ) {
                $responsible->setPassword(
                    $passwordHasher->hashPassword(
                        $responsible,
                        $plainPassword
                    )
                );
            }

            $entityManager->flush();

            $this->addFlash(
                'success',
                'Le responsable a été modifié.'
            );

            return $this->redirectToRoute(
                'app_admin_responsible_index'
            );
        }

        return $this->render('responsible/form.html.twig', [
            'form' => $form,
            'title' => 'Modifier le responsable',
        ]);
    }
}