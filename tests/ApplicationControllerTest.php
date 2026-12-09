<?php

namespace App\Tests;

use App\Entity\Category;
use App\Entity\Ticket;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ApplicationControllerTest extends WebTestCase
{
    public function testPublicHomeDisplaysTicketForm(): void
    {
        $client = static::createClient();

        $client->request('GET', '/');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains(
            'h1',
            'Comment pouvons-nous vous aider ?'
        );
        self::assertSelectorExists(
            'form[name="public_ticket"]'
        );
        self::assertSelectorExists(
            'input[name="public_ticket[authorEmail]"]'
        );
        self::assertSelectorExists(
            'select[name="public_ticket[category]"]'
        );
        self::assertSelectorExists(
            'textarea[name="public_ticket[description]"]'
        );
    }

    public function testPublicVisitorCanCreateTicket(): void
    {
        $client = static::createClient();
        $container = static::getContainer();

        $category = $container
            ->get('doctrine')
            ->getRepository(Category::class)
            ->findOneBy(['name' => 'Incident']);

        self::assertNotNull($category);

        $before = $container
            ->get('doctrine')
            ->getRepository(Ticket::class)
            ->count([]);

        $crawler = $client->request('GET', '/');

        $form = $crawler
            ->selectButton('Envoyer le ticket')
            ->form([
                'public_ticket[authorEmail]' =>
                    'nouveau.client@example.com',
                'public_ticket[category]' =>
                    (string) $category->getId(),
                'public_ticket[description]' =>
                    'Le client rencontre un problème avec son espace personnel.',
            ]);

        $client->submit($form);

        self::assertResponseRedirects('/');

        $client->followRedirect();

        self::assertSelectorTextContains(
            '.alert-success',
            'Votre ticket a été envoyé avec succès.'
        );

        $after = $container
            ->get('doctrine')
            ->getRepository(Ticket::class)
            ->count([]);

        self::assertSame($before + 1, $after);

        $createdTicket = $container
            ->get('doctrine')
            ->getRepository(Ticket::class)
            ->findOneBy(
                ['authorEmail' => 'nouveau.client@example.com']
            );

        self::assertNotNull($createdTicket);
        self::assertSame(
            'Nouveau',
            $createdTicket->getStatus()?->getName()
        );
    }

    public function testTicketAreaRequiresAuthentication(): void
    {
        $client = static::createClient();

        $client->request('GET', '/tickets');

        self::assertResponseRedirects('/login');
    }

    public function testAdminCanOpenTicketArea(): void
    {
        $client = static::createClient();

        $admin = static::getContainer()
            ->get('doctrine')
            ->getRepository(User::class)
            ->findOneBy(['email' => 'admin@agence.test']);

        self::assertNotNull($admin);

        $client->loginUser($admin);
        $client->request('GET', '/tickets');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Tickets');
        self::assertSelectorExists('table');
    }
}