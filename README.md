# Gestion des étudiants (Laravel)

TP de Licence 2 à l'ESATIC : application web de gestion des étudiants et des filières.

## Fonctionnalités

- CRUD complet des filières et des étudiants
- Relation filière / étudiants (Eloquent)
- Validation des formulaires
- Upload de la photo de l'étudiant, avec suppression de l'ancienne photo à la mise à jour

## Stack

PHP, Laravel, Blade

## Lancer le projet

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan serve
```
