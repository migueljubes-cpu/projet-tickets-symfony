<?php

namespace App\Controller;

use App\Entity\Ticket;
use App\Form\AdminTicketType;
use App\Form\StaffTicketType;
use App\Repository\TicketRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/tickets')]
#[IsGranted('ROLE_USER')]
final class TicketController extends AbstractController
{
    #[Route('', name: 'app_ticket_index', methods: ['GET'])]
    public function index(
        TicketRepository $ticketRepository
    ): Response {
        return $this->render('ticket/index.html.twig', [
            'tickets' => $ticketRepository->findBy(
                [],
                ['openedAt' => 'DESC']
            ),
        ]);
    }

    #[Route(
        '/{id}',
        name: 'app_ticket_show',
        requirements: ['id' => '\d+'],
        methods: ['GET']
    )]
    public function show(Ticket $ticket): Response
    {
        return $this->render('ticket/show.html.twig', [
            'ticket' => $ticket,
        ]);
    }

    #[Route(
        '/{id}/modifier',
        name: 'app_ticket_edit',
        requirements: ['id' => '\d+'],
        methods: ['GET', 'POST']
    )]
    public function edit(
        Ticket $ticket,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $previousStatus = $ticket->getStatus()?->getName();

        $formType = $this->isGranted('ROLE_ADMIN')
            ? AdminTicketType::class
            : StaffTicketType::class;

        $form = $this->createForm(
            $formType,
            $ticket
        );

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $newStatus = $ticket->getStatus()?->getName();

            if (
                $newStatus === 'Fermé' &&
                $ticket->getClosedAt() === null
            ) {
                $ticket->setClosedAt(
                    new \DateTimeImmutable()
                );
            }

            if (
                $previousStatus === 'Fermé' &&
                $newStatus !== 'Fermé'
            ) {
                $ticket->setClosedAt(null);
            }

            $entityManager->flush();

            $this->addFlash(
                'success',
                'Le ticket a été mis à jour.'
            );

            return $this->redirectToRoute(
                'app_ticket_show',
                ['id' => $ticket->getId()]
            );
        }

        return $this->render('ticket/edit.html.twig', [
            'ticket' => $ticket,
            'ticket_form' => $form,
            'is_admin' => $this->isGranted('ROLE_ADMIN'),
        ]);
    }
}