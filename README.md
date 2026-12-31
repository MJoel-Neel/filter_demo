# Recherche utilisateurs — PHP natif

Application de recherche et de filtrage d'utilisateurs. PHP 8.2/8.3, MySQL/MariaDB et extension mysqli (mysqlnd). Aucun Composer nécessaire.

## Installation rapide
1. Copier `.env.example` vers `.env` et configurer la connexion.
2. Créer la base `test` et importer `database/schema.sql` (ou adapter les tables existantes après sauvegarde). Importer `database/demo.sql` uniquement sur une base de test.
3. Créer un compte SQL dédié en lecture seule sur `utilisateurs` pour l'application.
4. Générer un hash : `php -r 'echo password_hash("votre-mot-de-passe", PASSWORD_DEFAULT), PHP_EOL;'`. Renseigner `ADMIN_EMAIL` et `ADMIN_PASSWORD_HASH` dans `.env`. Ne pas publier ces valeurs.
5. Lancer `php -S localhost:8000` à la racine du projet, puis ouvrir `http://localhost:8000`.

Consulter `docs/GUIDE_UTILISATION.md` pour les précautions de production et `docs/ARCHITECTURE.md` pour les routes.

## Interface et données de démonstration
Le thème clair/sombre est conservé localement. Les filtres sont dépliables. `database/demo.sql` ajoute 100 profils fictifs avec des adresses réservées à la démonstration ; les deux profils de la version précédente restent inchangés si déjà importés. Ne pas importer sur une base de production.
