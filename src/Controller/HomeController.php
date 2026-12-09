<?php

namespace App\Controller;

use App\Entity\Ticket;
use App\Form\PublicTicketType;
use App\Service\TicketManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET', 'POST'])]
    public function index(
        Request $request,
        TicketManager $ticketManager
    ): Response {
        $ticket = new Ticket();

        $ticketManager->initializePublicTicket($ticket);

        $form = $this->createForm(
            PublicTicketType::class,
            $ticket
        );

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $ticketManager->createPublicTicket($ticket);

            $this->addFlash(
                'success',
                'Votre ticket a été envoyé avec succès.'
            );

            return $this->redirectToRoute('app_home');
        }

        return $this->render('home/index.html.twig', [
            'ticket_form' => $form,
        ]);
    }
}