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

- **Paiement** : un rendez-vous confirmé peut être réglé en ligne par carte bancaire via la passerelle **CMI** (Centre Monétique Interbancaire, 3D Secure) ou à la clinique depuis l'espace patient. Aucune donnée de carte ne transite par MediRendezVous : le patient est redirigé vers la page sécurisée du CMI, puis le paiement est enregistré après vérification de la signature du retour CMI (callback serveur `/cmi/callback`, avec repli sur le retour navigateur signé `/cmi/ok`). Voir « Paiement en ligne réel (CMI) » ci-dessous.
- **Avis** : chaque patient ayant un rendez-vous confirmé ou terminé peut laisser une note de 1 à 5 étoiles et un commentaire par médecin.
- **Emails** : quand un médecin ou l'administrateur confirme ou annule une demande, un email est envoyé au patient ; le patient reçoit aussi un email récapitulatif lorsqu'il annule lui-même son rendez-vous. Par défaut (`MAIL_MAILER=log`), il est seulement écrit dans les logs. Pour un envoi réel vers Gmail : se connecter en administrateur, ouvrir **Paramètres email** (`/admin/email`), saisir une adresse Gmail et un mot de passe d'application Google (16 caractères, validation en deux étapes activée), enregistrer puis envoyer un email de test.
- **Administration** : gestion des médecins (ajout, modification, activation/désactivation — `/admin/medecins`), des spécialités (`/admin/specialites`) et de tous les rendez-vous avec filtres par statut (`/admin/rendez-vous`).
- **Médecin** : gestion des disponibilités hebdomadaires (jours, horaires, durée des créneaux) depuis `/medecin/disponibilites`.

## Paiement en ligne réel (CMI)

La carte bancaire est encaissée réellement avec la solution e-commerce du **CMI** (cartes marocaines et internationales Visa/Mastercard, 3D Secure). Le paquet officiel `cmi-solutions/cmi-laravel` gère le hachage ver3, la redirection vers la page CMI et la vérification des retours.

1. Signer un contrat e-commerce avec le CMI (via votre banque) et obtenir l'**identifiant marchand** (`clientid`) et la **clé marchande** (`storekey`), d'abord en environnement **test**, puis en **production**.
2. Se connecter en administrateur, ouvrir **Paiements** (`/admin/paiement`), choisir l'environnement, saisir l'identifiant et la clé marchande, enregistrer, puis cliquer sur « Tester la configuration CMI ».
3. Passer un paiement de test depuis un compte patient (carte de test fournie par CMI) : le rendez-vous passe automatiquement à « Payé » après validation.
4. Passer en **Production**. Le site doit être accessible en `https://` avec une URL publique dans `APP_URL` (le callback CMI `/cmi/callback` doit être joignable en https) et l'IP du serveur doit être déclarée auprès du CMI.

Variables `.env` correspondantes (elles sont écrites automatiquement par la page d'administration) :

```dotenv
CMI_ENVIRONMENT=test            # test ou production
CMI_CLIENT_ID=                  # identifiant marchand CMI
CMI_STORE_KEY=                  # clé marchande CMI (secret, jamais en base ni affichée)
PAYMENT_DEMO_MODE=false         # true = ancienne carte de test locale quand CMI n'est pas configuré
```

Tant qu'aucun identifiant CMI n'est renseigné : si `PAYMENT_DEMO_MODE=true` (valeur par défaut du `.env` local), l'ancienne carte de test de démonstration reste disponible ; sinon la carte bancaire est masquée et seul le règlement à la clinique est proposé. **En production, laisser `PAYMENT_DEMO_MODE=false`.** Les solutions Cash Plus ou PayZone nécessitent un contrat et une intégration API distincts.

Les horaires hebdomadaires sont dans `doctor_availabilities` (0=dimanche, 6=samedi). Les demandes restent en attente jusqu'à validation. Le serveur recalcule les créneaux et la transaction ainsi que l'index unique protègent contre les doubles réservations.

## Sécurité (mise en ligne)

Le code applique déjà les protections principales : échappement Blade, requêtes Eloquent paramétrées, protection CSRF sur tous les formulaires, mots de passe hachés (bcrypt), limitation des tentatives de connexion (5 essais/minute) et des inscriptions / mots de passe oubliés, contrôle d’accès sur chaque rendez-vous, paiement et avis (un patient ne voit que ses données), vérification de signature CMI et contrôle du montant côté serveur, aucune donnée bancaire stockée, en-têtes de sécurité (`X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`, HSTS en HTTPS) et cookies de session chiffrés + `Secure` sur l’installation de production.

Checklist avant d’encaisser des paiements réels :

1. **HTTPS actif** sur tout le site (SSL InfinityFree ou certificat Render), `APP_URL` en `https://`, `APP_ENV=production`, `APP_DEBUG=false`.
2. **Supprimer `public/install.php`** une fois l’installation terminée (le fichier est déjà verrouillé par `storage/app/install.lock`, mais mieux vaut le retirer).
3. **Compte administrateur personnel** : l’installateur InfinityFree demande votre email et un mot de passe fort (10 caractères minimum, lettres + chiffres) et remplace l’admin de démonstration. Sur une installation déjà en ligne, changez immédiatement le mot de passe via **Mon profil → Changer le mot de passe** puis l’email.
4. **Comptes de démonstration** (`medecin1..7@`, `patient1..5@` — mot de passe `Password123!`) : changez leurs mots de passe ou supprimez-les (et leurs rendez-vous/avis) avant l’ouverture au public.
5. **Secrets** : ne jamais committer `.env` ; la clé marchande CMI et le mot de passe d’application Gmail restent uniquement dans `.env` sur le serveur. En cas de fuite, régénérer la clé (`APP_KEY`) ou demander un nouveau `storekey` au CMI.
6. **Sauvegardes** : sauvegarde régulière de la base MySQL (export depuis InfinityFree/phpMyAdmin) et du `.env`.
7. **Mises à jour** : `composer update` / correctifs Laravel et du paquet CMI avant chaque période d’exploitation ; surveiller `storage/logs/laravel.log` (ne contient pas de données de carte).
8. **Accès serveur** : mot de passe de l’hébergement fort et unique, activation de la double authentification sur InfinityFree, GitHub et le compte Gmail expéditeur.
9. **En-têtes / cookies** : en production, laisser `SESSION_ENCRYPT=true` et `SESSION_SECURE_COOKIE=true` (déjà écrits par l’installateur) ; ne pas désactiver le SSL.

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
