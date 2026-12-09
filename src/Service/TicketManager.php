<?php

namespace App\Service;

use App\Entity\Ticket;
use App\Repository\StatusRepository;
use Doctrine\ORM\EntityManagerInterface;
use RuntimeException;

final class TicketManager
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly StatusRepository $statusRepository,
    ) {
    }

    public function initializePublicTicket(Ticket $ticket): void
    {
        if ($ticket->getStatus() !== null) {
            return;
        }

        $newStatus = $this->statusRepository->findOneBy([
            'name' => 'Nouveau',
        ]);

        if ($newStatus === null) {
            throw new RuntimeException(
                'Le statut initial Nouveau est introuvable.'
            );
        }

        $ticket->setStatus($newStatus);
    }

    public function createPublicTicket(Ticket $ticket): void
    {
        $this->initializePublicTicket($ticket);

        $this->entityManager->persist($ticket);
        $this->entityManager->flush();
    }

    public function closeTicket(Ticket $ticket): void
    {
        $closedStatus = $this->statusRepository->findOneBy([
            'name' => 'Fermé',
        ]);

        if ($closedStatus === null) {
            throw new RuntimeException(
                'Le statut Fermé est introuvable.'
            );
        }

        $ticket->setStatus($closedStatus);
        $ticket->setClosedAt(new \DateTimeImmutable());

        $this->entityManager->flush();
    }
}