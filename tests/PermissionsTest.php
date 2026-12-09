<?php

namespace App\Tests;

use App\Entity\Ticket;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class PermissionsTest extends WebTestCase
{
    public function testStaffCanViewTickets(): void
    {
        $client = static::createClient();

        $staff = static::getContainer()
            ->get('doctrine')
            ->getRepository(User::class)
            ->findOneBy(['email' => 'staff@agence.test']);

        self::assertNotNull($staff);

        $client->loginUser($staff);
        $client->request('GET', '/tickets');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Tickets');
    }

    public function testStaffCanOnlyModifyStatus(): void
    {
        $client = static::createClient();

        $staff = static::getContainer()
            ->get('doctrine')
            ->getRepository(User::class)
            ->findOneBy(['email' => 'staff@agence.test']);

        $ticket = static::getContainer()
            ->get('doctrine')
            ->getRepository(Ticket::class)
            ->findOneBy([]);

        self::assertNotNull($staff);
        self::assertNotNull($ticket);

        $client->loginUser($staff);
        $client->request(
            'GET',
            '/tickets/'.$ticket->getId().'/modifier'
        );

        self::assertResponseIsSuccessful();
        self::assertSelectorExists(
            'select[name="staff_ticket[status]"]'
        );
        self::assertSelectorNotExists(
            'select[name="staff_ticket[responsible]"]'
        );
    }

    public function testStaffCannotAccessAdministration(): void
    {
        $client = static::createClient();

        $staff = static::getContainer()
            ->get('doctrine')
            ->getRepository(User::class)
            ->findOneBy(['email' => 'staff@agence.test']);

        self::assertNotNull($staff);

        $client->loginUser($staff);
        $client->request('GET', '/admin');

        self::assertResponseStatusCodeSame(403);
    }

    public function testAdminCanAccessAllAdministrationPages(): void
    {
        $client = static::createClient();

        $admin = static::getContainer()
            ->get('doctrine')
            ->getRepository(User::class)
            ->findOneBy(['email' => 'admin@agence.test']);

        self::assertNotNull($admin);

        $client->loginUser($admin);

        foreach ([
            '/admin',
            '/admin/categories',
            '/admin/etats',
            '/admin/responsables',
            '/admin/tickets',
        ] as $url) {
            $client->request('GET', $url);
            self::assertResponseIsSuccessful();
        }
    }

    public function testAdminCanModifyResponsible(): void
    {
        $client = static::createClient();

        $admin = static::getContainer()
            ->get('doctrine')
            ->getRepository(User::class)
            ->findOneBy(['email' => 'admin@agence.test']);

        $ticket = static::getContainer()
            ->get('doctrine')
            ->getRepository(Ticket::class)
            ->findOneBy([]);

        self::assertNotNull($admin);
        self::assertNotNull($ticket);

        $client->loginUser($admin);
        $client->request(
            'GET',
            '/tickets/'.$ticket->getId().'/modifier'
        );

        self::assertResponseIsSuccessful();
        self::assertSelectorExists(
            'select[name="admin_ticket[status]"]'
        );
        self::assertSelectorExists(
            'select[name="admin_ticket[responsible]"]'
        );
    }
}