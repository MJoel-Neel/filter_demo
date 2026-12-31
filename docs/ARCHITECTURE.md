# Architecture

- `index.php` : page, authentification, rendu, pagination.
- `config/database.php` : configuration et connexion MySQLi.
- `includes/helpers.php` : échappement, sessions, CSRF, erreurs, en-têtes.
- `includes/search.php` : validation, requêtes préparées et suggestions.
- `api/suggestions.php` : endpoint JSON GET authentifié.
- `assets/` : CSS, JavaScript et favicon SVG.
- `database/` : schéma initial et données fictives.
- `filter.php`, `trait.php`, `db.php`, `filter.css` : adaptateurs de compatibilité.

GET `index.php` affiche la page ; POST `index.php` gère connexion/déconnexion avec CSRF. Les requêtes SQL utilisent des paramètres liés, des limites et une liste blanche pour le tri. L'autocomplétion utilise un préfixe ; la recherche principale utilise une recherche partielle et peut nécessiter un scan. Les index ne garantissent pas l'accélération des jokers initiaux.
