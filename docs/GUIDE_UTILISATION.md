# Guide d'utilisation

Prérequis : PHP 8.2 ou 8.3, mysqli/mysqlnd, MySQL/MariaDB, mbstring recommandée, HTTPS en production. Copier `.env.example` en `.env` ; les variables d'environnement système prennent priorité. Définir les identifiants de base et le compte administrateur avec un hash `password_hash()`. Ne pas utiliser root ni publier `.env`.

Importer `database/schema.sql` sur une base neuve. Pour une base existante, comparer les colonnes, types, contraintes et index avant toute modification : le script n'est pas une migration d'une table déjà présente. Les données de démonstration sont fictives et facultatives.

Lancer `php -S localhost:8000` uniquement en développement. En production, utiliser Apache/Nginx avec PHP-FPM, désactiver l'affichage des erreurs, activer HTTPS et interdire l'accès web à `.env`, config/, includes/, docs/, database/ et tests/ (ou placer ces dossiers hors racine web). Le serveur intégré n'est pas adapté à la production.

Se connecter avec le compte configuré, rechercher par nom ou prénom, éventuellement utiliser les filtres et la pagination. Les suggestions nécessitent deux caractères. L'historique et le thème sont locaux au navigateur. Pour les effacer, utiliser les paramètres du navigateur.

SEO : `PUBLIC_SEO=false` par défaut, car les données sont privées. Ne l'activer que pour une page publique distincte ne révélant pas les données privées.
