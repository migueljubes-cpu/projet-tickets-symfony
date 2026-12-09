<?php

namespace App\Controller;

use App\Entity\Ticket;
use App\Form\AdminFullTicketType;
use App\Repository\StatusRepository;
use App\Repository\TicketRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/tickets')]
#[IsGranted('ROLE_ADMIN')]
final class AdminTicketController extends AbstractController
{
    #[Route(
        '',
        name: 'app_admin_ticket_index',
        methods: ['GET']
    )]
    public function index(
        TicketRepository $ticketRepository
    ): Response {
        return $this->render('admin_ticket/index.html.twig', [
            'tickets' => $ticketRepository->findBy(
                [],
                ['openedAt' => 'DESC']
            ),
        ]);
    }

    #[Route(
        '/ajouter',
        name: 'app_admin_ticket_new',
        methods: ['GET', 'POST']
    )]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        StatusRepository $statusRepository
    ): Response {
        $ticket = new Ticket();

        $initialStatus = $statusRepository->findOneBy([
            'name' => 'Nouveau',
        ]);

        if ($initialStatus !== null) {
            $ticket->setStatus($initialStatus);
        }

        $form = $this->createForm(
            AdminFullTicketType::class,
            $ticket
        );

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($ticket);
            $entityManager->flush();

            $this->addFlash(
                'success',
                'Le ticket a été ajouté.'
            );

            return $this->redirectToRoute(
                'app_admin_ticket_index'
            );
        }

        return $this->render('admin_ticket/form.html.twig', [
            'form' => $form,
            'title' => 'Ajouter un ticket',
        ]);
    }

    #[Route(
        '/{id}/modifier',
        name: 'app_admin_ticket_edit',
        requirements: ['id' => '\d+'],
        methods: ['GET', 'POST']
    )]
    public function edit(
        Ticket $ticket,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $form = $this->createForm(
            AdminFullTicketType::class,
            $ticket
        );

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if (
                $ticket->getStatus()?->getName() === 'Fermé' &&
                $ticket->getClosedAt() === null
            ) {
                $ticket->setClosedAt(
                    new \DateTimeImmutable()
                );
            }

            $entityManager->flush();

            $this->addFlash(
                'success',
                'Le ticket a été modifié.'
            );

            return $this->redirectToRoute(
                'app_admin_ticket_index'
            );
        }

        return $this->render('admin_ticket/form.html.twig', [
            'form' => $form,
            'title' => 'Modifier le ticket',
        ]);
    }
}