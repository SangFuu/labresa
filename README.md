# LabResa

LabResa est une application web de réservation de matériel pour un laboratoire de recherche (ordinateurs portables, vidéoprojecteurs, caméras, capteurs…).
Les membres du labo consultent le matériel disponible et le réservent pour une période ; les administrateurs gèrent le matériel et valident ou refusent les réservations.

> Projet personnel pour apprendre Symfony, réalisé étape par étape.

## Fonctionnalités

- [x] Page d'accueil et menu commun
- [ ] Matériel et catégories (base de données)
- [ ] Gestion du matériel (ajout, modification, suppression)
- [ ] Connexion et rôles (membre / administrateur)
- [ ] Réservation de matériel
- [ ] Règles métier (dates valides, pas de double réservation)
- [ ] Espace administrateur (validation des réservations)

## Technologies

- [Symfony](https://symfony.com/) 8.1
- PHP 8.4+
- Doctrine ORM
- Twig
- SQLite
- PHPUnit

## Installation

Prérequis : PHP 8.4+, [Composer](https://getcomposer.org/) et la [Symfony CLI](https://symfony.com/download).

```bash
git clone https://github.com/SangFuu/labresa.git
cd labresa
composer install
php bin/console doctrine:migrations:migrate
symfony serve
```

Puis ouvrir http://127.0.0.1:8000 dans le navigateur.

## Lancer les tests

```bash
php bin/phpunit
```

## Auteur

Marwane El Fadily
