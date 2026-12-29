# MediRendezVous

Application Laravel 12 de prise de rendez-vous médicaux. Interface responsive sur mesure (design system bleu & beige), rôles patient/médecin/administrateur, spécialités et réservation de créneaux.

## Installation locale

Prérequis : PHP 8.2+, Composer, Node.js/npm et MySQL (SQLite convient aussi pour un essai local).

```bash
composer install
copy .env.example .env
php artisan key:generate
```

Créer une base MySQL `medirdv`, puis régler les paramètres `DB_*` dans `.env`.

```bash
npm install
npm run build
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Comptes de démonstration (mot de passe commun `Password123!`) : `admin@medirdv.test`, `medecin1@medirdv.test`, `patient1@medirdv.test`.

## Paiement, avis et emails de confirmation

- **Paiement** : un rendez-vous confirmé peut être réglé en ligne (carte bancaire simulée — aucune donnée bancaire n'est enregistrée) ou à la clinique depuis l'espace patient.
- **Avis** : chaque patient ayant un rendez-vous confirmé ou terminé peut laisser une note de 1 à 5 étoiles et un commentaire par médecin.
- **Emails** : quand un médecin ou l'administrateur confirme ou annule une demande, un email est envoyé au patient ; le patient reçoit aussi un email récapitulatif lorsqu'il annule lui-même son rendez-vous. Par défaut (`MAIL_MAILER=log`), il est seulement écrit dans les logs. Pour un envoi réel vers Gmail : se connecter en administrateur, ouvrir **Paramètres email** (`/admin/email`), saisir une adresse Gmail et un mot de passe d'application Google (16 caractères, validation en deux étapes activée), enregistrer puis envoyer un email de test.
- **Administration** : gestion des médecins (ajout, modification, activation/désactivation — `/admin/medecins`), des spécialités (`/admin/specialites`) et de tous les rendez-vous avec filtres par statut (`/admin/rendez-vous`).
- **Médecin** : gestion des disponibilités hebdomadaires (jours, horaires, durée des créneaux) depuis `/medecin/disponibilites`.

Les horaires hebdomadaires sont dans `doctor_availabilities` (0=dimanche, 6=samedi). Les demandes restent en attente jusqu'à validation. Le serveur recalcule les créneaux et la transaction ainsi que l'index unique protègent contre les doubles réservations.

## Base MySQL avec XAMPP

1. Démarrer **MySQL** dans le panneau XAMPP.
2. Ouvrir `http://localhost/phpmyadmin`, puis importer `database/xampp/01_create_database.sql` (ou exécuter son contenu dans l'onglet SQL). Cela crée la base vide `medirdv`.
3. Vérifier les paramètres `DB_*` du fichier `.env` : `DB_CONNECTION=mysql`, hôte `127.0.0.1`, port `3306`, base `medirdv`, utilisateur `root` et mot de passe vide par défaut sur une installation XAMPP locale.
4. Dans un terminal à la racine du projet, exécuter `php artisan config:clear`, puis `php artisan migrate --seed`.

Les migrations créent les tables du projet (`users`, `specialties`, `doctors`, `doctor_availabilities`, `appointments`, `notifications`) ainsi que les tables Laravel pour sessions, cache et files d'attente. Les clés étrangères relient les médecins aux utilisateurs et spécialités, et les rendez-vous aux médecins et patients. La contrainte unique médecin + heure empêche les réservations en double. Le seeder insère les comptes et données de démonstration.

## Mise en ligne (GitHub + Render)

Le dépôt est prêt pour un hébergement gratuit sur [Render](https://render.com) : `Dockerfile` (Apache + PHP 8.3), `docker/start.sh` et `render.yaml` (offre `free`). En ligne, l'application utilise une base **SQLite** migrée et seedée automatiquement au démarrage (les données de démonstration sont réinitialisées à chaque redéploiement) ; en local, rien ne change (MySQL/XAMPP).

1. Créer un dépôt GitHub et y pousser ce projet (`main`).
2. Sur Render : **New → Blueprint**, choisir le dépôt GitHub ; Render détecte `render.yaml` et crée le service web.
3. À la fin du déploiement, l'application est disponible sur `https://<nom-du-service>.onrender.com` (l'URL est injectée automatiquement via `RENDER_EXTERNAL_URL`).

Comptes de démonstration en ligne : `admin@medirdv.test`, `medecin1..7@medirdv.test`, `patient1..5@medirdv.test` — mot de passe `Password123!`.
