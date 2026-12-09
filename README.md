# Projet Tickets Symfony

Application Symfony de gestion des tickets clients.

## Fonctionnalites

- Creation publique de tickets
- Validation de l'adresse e-mail et de la description
- Attribution automatique du statut Nouveau
- Authentification du personnel
- Liste et detail des tickets
- Modification du statut et du responsable
- Date de fermeture automatique
- Migrations et fixtures Doctrine
- Tests fonctionnels PHPUnit

## Technologies

- PHP 8.3
- Symfony 7.4
- Doctrine ORM
- MySQL 8.4
- Twig
- PHPUnit

## Installation

1. Executer composer install
2. Configurer DATABASE_URL dans .env.local
3. Creer la base de donnees
4. Executer les migrations
5. Charger les fixtures
6. Demarrer le serveur Symfony

## Comptes de demonstration

Administrateur : admin@agence.test / Admin123!

Personnel : staff@agence.test / Staff123!

## Tests

Executer : php bin/phpunit

## Depot

https://github.com/migueljubes-cpu/projet-tickets-symfony
