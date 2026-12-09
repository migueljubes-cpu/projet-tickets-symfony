<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Status;
use App\Entity\Ticket;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $categories = [];

        foreach ([
            'Incident',
            'Panne',
            'Evolution',
            'Anomalie',
            'Information',
        ] as $categoryName) {
            $category = new Category();
            $category->setName($categoryName);

            $manager->persist($category);
            $categories[$categoryName] = $category;
        }

        $statuses = [];

        foreach ([
            'Nouveau',
            'Ouvert',
            'Résolu',
            'Fermé',
        ] as $statusName) {
            $status = new Status();
            $status->setName($statusName);

            $manager->persist($status);
            $statuses[$statusName] = $status;
        }

        $admin = new User();
        $admin->setEmail('admin@agence.test');
        $admin->setDisplayName('Administrateur');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword(
            $this->passwordHasher->hashPassword(
                $admin,
                'Admin123!'
            )
        );

        $manager->persist($admin);

        $staff = new User();
        $staff->setEmail('staff@agence.test');
        $staff->setDisplayName('Personnel agence');
        $staff->setRoles(['ROLE_STAFF']);
        $staff->setPassword(
            $this->passwordHasher->hashPassword(
                $staff,
                'Staff123!'
            )
        );

        $manager->persist($staff);

        $ticketOne = new Ticket();
        $ticketOne->setAuthorEmail('client1@example.com');
        $ticketOne->setDescription(
            'Le formulaire de contact ne transmet plus les messages.'
        );
        $ticketOne->setCategory($categories['Incident']);
        $ticketOne->setStatus($statuses['Nouveau']);

        $manager->persist($ticketOne);

        $ticketTwo = new Ticket();
        $ticketTwo->setAuthorEmail('client2@example.com');
        $ticketTwo->setDescription(
            'Le site affiche une erreur lors de la validation du panier.'
        );
        $ticketTwo->setCategory($categories['Anomalie']);
        $ticketTwo->setStatus($statuses['Ouvert']);
        $ticketTwo->setResponsible($staff);

        $manager->persist($ticketTwo);

        $ticketThree = new Ticket();
        $ticketThree->setAuthorEmail('client3@example.com');
        $ticketThree->setDescription(
            'Le client souhaite ajouter une nouvelle page de services.'
        );
        $ticketThree->setCategory($categories['Evolution']);
        $ticketThree->setStatus($statuses['Résolu']);
        $ticketThree->setResponsible($admin);

        $manager->persist($ticketThree);

        $manager->flush();
    }
}