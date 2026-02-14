# Systeme de Gestion Universitaire

Application web de gestion universitaire permettant de digitaliser la gestion des etudiants et des enseignants.

Developpee avec **Laravel 12**, **PostgreSQL** et **Bootstrap 5**, en respectant strictement l'architecture **MVC**.

## Fonctionnalites

### Module Etudiants
- CRUD complet (ajout, modification, consultation, suppression logique)
- Recherche par matricule, nom ou prenom
- Filtrage par statut (actif / inactif / tous)
- Pagination

### Module Enseignants
- CRUD complet (ajout, modification, consultation, suppression logique)
- Recherche par matricule, nom, prenom ou departement
- Filtrage par statut (actif / inactif / tous)
- Pagination

### Dashboard
- Statistiques en temps reel (nombre d'etudiants et enseignants actifs/inactifs)
- Acces rapide aux modules

## Stack technique

| Composant       | Technologie          |
|-----------------|----------------------|
| Framework       | Laravel 12           |
| PHP             | 8.5                  |
| Base de donnees | PostgreSQL 17 (Docker) |
| Frontend        | Blade + Bootstrap 5  |
| Architecture    | MVC strict           |

## Prerequisites

- PHP >= 8.2
- Composer
- Docker (pour PostgreSQL)

## Installation

```bash
# 1. Cloner le projet
git clone <url-du-repo>
cd SYST-ME-DE-GESTION-UNIVERSITAIRE

# 2. Installer les dependances
composer install

# 3. Configurer l'environnement
cp .env.example .env
php artisan key:generate
```

## Configuration de la base de donnees

Le projet utilise PostgreSQL via Docker. Modifier le fichier `.env` :

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5433
DB_DATABASE=gestion_universitaire
DB_USERNAME=postgres
DB_PASSWORD=passer
```

Creer la base de donnees :

```bash
docker exec postgres-assurance psql -U postgres -c "CREATE DATABASE gestion_universitaire;"
```

## Migrations et seeders

```bash
# Executer les migrations
php artisan migrate

# Charger les donnees de test (12 etudiants + 8 enseignants)
php artisan db:seed
```

## Lancer le serveur

```bash
php artisan serve
```

L'application est accessible sur **http://127.0.0.1:8000**

## Structure du projet

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── DashboardController.php
│   │   ├── EtudiantController.php
│   │   └── EnseignantController.php
│   └── Requests/
│       ├── StoreEtudiantRequest.php
│       ├── UpdateEtudiantRequest.php
│       ├── StoreEnseignantRequest.php
│       └── UpdateEnseignantRequest.php
├── Models/
│   ├── Etudiant.php
│   └── Enseignant.php
resources/views/
├── layouts/app.blade.php
├── dashboard.blade.php
├── etudiants/
│   ├── index.blade.php
│   ├── create.blade.php
│   └── edit.blade.php
└── enseignants/
    ├── index.blade.php
    ├── create.blade.php
    └── edit.blade.php
database/
├── migrations/
├── seeders/
│   ├── DatabaseSeeder.php
│   ├── EtudiantSeeder.php
│   └── EnseignantSeeder.php
└── exports/
    └── gestion_universitaire.sql
```

## Bonnes pratiques appliquees

- **Form Requests** pour la validation
- **Scopes Eloquent** (`scopeActive`, `scopeSearch`)
- **Suppression logique** (statut = inactif, pas de delete physique)
- **Messages flash** (success/error)
- **Aucune logique metier dans les vues**
- **Validation en francais** avec messages personnalises
- **Pagination** avec conservation des parametres de recherche