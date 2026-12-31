<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/search.php';
headers();
startSession();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!checkCsrf()) {
        $error = 'Session expirée. Réessayez.';
    } elseif (($_POST['action'] ?? '') === 'logout') {
        $_SESSION = [];
        session_destroy();
        header('Location: index.php');
        exit;
    } elseif (($_POST['action'] ?? '') === 'login') {
        if (($_SESSION['blocked_until'] ?? 0) > time()) {
            $error = 'Trop de tentatives. Réessayez plus tard.';
        } else {
            $c = config();
            $email = $_POST['email'] ?? null;
            $password = $_POST['password'] ?? null;
            $hash = $c['ADMIN_PASSWORD_HASH'] ?? '';
            if (is_string($email) && is_string($password) && strlen($password) <= 1024 && ($c['ADMIN_EMAIL'] ?? '') !== '' && hash_equals($c['ADMIN_EMAIL'], $email) && $hash !== '' && password_verify($password, $hash)) {
                session_regenerate_id(true);
                $_SESSION['admin'] = true;
                header('Location: index.php');
                exit;
            }
            $error = 'Identifiants invalides ou compte non configuré.';
            $_SESSION['attempts'] = ($_SESSION['attempts'] ?? 0) + 1;
            if ($_SESSION['attempts'] >= 5) {
                $_SESSION['blocked_until'] = time() + 900;
                $_SESSION['attempts'] = 0;
            }
        }
    }
}
$public = ($c ?? config())['APP_NAME'] ?? 'Recherche utilisateurs';
$criteria = criteria();
$result = null;
if (loggedIn()) {
    if (!validCriteria($criteria)) {
        $error = 'Critères invalides (100 caractères maximum, âge entre 0 et 120).';
    } elseif (array_filter(array_intersect_key($criteria, array_flip(['q', 'ville', 'pays', 'statut', 'role', 'min_age', 'max_age']))) !== []) {
        try {
            $result = searchUsers(db(), $criteria);
        } catch (Throwable $e) {
            fail($e);
            $error = 'Recherche indisponible. Réessayez plus tard.';
        }
    }
}
function pageLink(array $c, int $page): string
{
    return '?' . http_build_query(array_merge($c, ['page' => $page]));
}
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Interface de recherche et de filtrage des utilisateurs autorisés.">
    <?php if (($c['PUBLIC_SEO'] ?? 'false') !== 'true'): ?>
        <meta name="robots" content="noindex, nofollow"><?php endif; ?>
    <title><?= e($public) ?></title>
    <link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="assets/css/filter.css">
    <script defer src="assets/js/search.js"></script>
</head>

<body class="<?= loggedIn() ? 'dashboard' : 'login' ?>">
    <main>
        <header>
            <div class="brand"><span class="brand-icon">⌕</span>
                <div>
                    <h1><?= e($public) ?></h1><small>Administration des utilisateurs</small>
                </div>
            </div>
            <div class="header-actions"><button id="theme" type="button"
                aria-label="Changer de thème">◐</button><?php if (loggedIn()): ?>
                    <form method="post"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden"
                        name="action" value="logout"><button>Déconnexion</button></form><?php endif; ?>
            </div>
        </header>
        <?php if ($error): ?>
            <p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
        <?php if (!loggedIn()): ?>
            <div class="login-card"><span class="eyebrow">ESPACE SÉCURISÉ</span>
                <h2>Bon retour !</h2>
                <p>Connectez-vous pour accéder à la gestion des utilisateurs.</p>
                <form method="post"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden"
                    name="action" value="login"><label for="email">Adresse e-mail</label><input id="email" name="email"
                        type="email" required autocomplete="username"><label for="password">Mot de passe</label><input
                            id="password" name="password" type="password" required autocomplete="current-password"><button
                                class="primary">Se connecter <span>→</span></button></form>
            </div>
        <?php else: ?>
            <div class="intro"><span class="eyebrow">GESTION DES UTILISATEURS</span>
                <h2>Rechercher un utilisateur</h2>
                <p>Retrouvez et filtrez rapidement les profils enregistrés.</p>
            </div>
            <form id="search" method="get">
                <div class="search-row">
                    <div class="search-input"><label for="search-field">Rechercher par nom ou prénom</label><input
                        id="search-field" name="val" placeholder="Ex. Alice Martin…" value="<?= e($criteria['q']) ?>"
                        autocomplete="off" role="combobox" aria-expanded="false" aria-controls="filter">
                        <ul id="filter" role="listbox" hidden></ul>
                    </div><button class="primary">Rechercher <span>→</span></button>
                </div>
                <div id="history"></div>
                <details>
                    <summary>Filtres complémentaires</summary>
                    <fieldset>
                        <legend>Affiner la recherche</legend>

                        <div class="filters-grid">

            <?php
            $textFilters = [
                'ville' => 'Ville',
                'pays' => 'Pays',
                'statut' => 'Statut',
                'role' => 'Rôle'
            ];
            ?>

            <?php foreach ($textFilters as $k => $label): ?>
                <div class="filter-field">
                    <label for="<?= e($k) ?>">
                <?= e($label) ?>
                    </label>

                    <input type="text" id="<?= e($k) ?>" name="<?= e($k) ?>" value="<?= e($criteria[$k]) ?>">
                </div>
            <?php endforeach; ?>

            <?php
            $ageFilters = [
                'min_age' => 'Âge minimum',
                'max_age' => 'Âge maximum'
            ];
            ?>

            <?php foreach ($ageFilters as $k => $label): ?>
                <div class="filter-field">
                    <label for="<?= e($k) ?>">
                <?= e($label) ?>
                    </label>

                    <input type="number" min="0" max="120" id="<?= e($k) ?>" name="<?= e($k) ?>"
                        value="<?= e($criteria[$k]) ?>">
                </div>
            <?php endforeach; ?>

                            <div class="filter-field">
                                <label for="sort">Trier par</label>

                                <select id="sort" name="sort">
            <?php
            $sortOptions = [
                'nom' => 'Nom',
                'prenom' => 'Prénom',
                'date_inscription' => 'Date d’inscription'
            ];
            ?>

            <?php foreach ($sortOptions as $k => $v): ?>
                            <option value="<?= e($k) ?>" <?= $criteria['sort'] === $k ? 'selected' : '' ?>
                >
                <?= e($v) ?>
                            </option>
            <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="filter-field">
                                <label for="direction">Ordre</label>

                                <select id="direction" name="direction">
                                    <option value="asc" <?= $criteria['direction'] === 'ASC' ? 'selected' : '' ?>
                    >
                                        Croissant
                                    </option>

                                    <option value="desc" <?= $criteria['direction'] === 'DESC' ? 'selected' : '' ?>
                    >
                                        Décroissant
                                    </option>
                                </select>
                            </div>

                        </div>
                    </fieldset>

                    <button class="primary">Appliquer les filtres</button>
                </details>
            </form>
            <p id="status" role="status" aria-live="polite"></p>
            <section id="result" aria-label="Résultats">
            <?php if ($result): ?>
                <div class="results-header">
                    <h2>Résultats de recherche</h2><span><?= $result['total'] ?> utilisateur(s)</span>
                </div><?php if (!$result['rows']): ?>
                    <div class="empty">⌕<h3>Aucun utilisateur trouvé</h3>
                        <p>Essayez un autre nom ou modifiez vos filtres.</p>
                    </div><?php endif; ?>
                <div class="results-list"><?php foreach ($result['rows'] as $row): ?>
                    <article class="users">
                        <h2><span
                            class="avatar"><?= e((preg_split('//u', $row['prenom'], -1, PREG_SPLIT_NO_EMPTY)[0] ?? '') . (preg_split('//u', $row['nom'], -1, PREG_SPLIT_NO_EMPTY)[0] ?? '')) ?></span><?= e($row['prenom'] . ' ' . $row['nom']) ?>
                        </h2>
                        <dl><?php foreach (['id' => 'Identifiant', 'age' => 'Âge', 'ville' => 'Ville', 'pays' => 'Pays', 'email' => 'E-mail', 'role' => 'Rôle', 'statut' => 'Statut', 'date_inscription' => 'Date d’inscription', 'score' => 'Score'] as $k => $label): ?>
                            <dt><?= e($label) ?></dt>
                            <dd><?= e($row[$k]) ?></dd><?php endforeach; ?>
                        </dl>
                    </article><?php endforeach; ?>
                </div><?php if ($result['pages'] > 1): ?>
                    <nav aria-label="Pagination"><?php if ($result['page'] > 1): ?><a
                        href="<?= e(pageLink($criteria, $result['page'] - 1)) ?>">Précédent</a><?php endif; ?> Page
                    <?= $result['page'] ?> / <?= $result['pages'] ?> <?php if ($result['page'] < $result['pages']): ?><a
                        href="<?= e(pageLink($criteria, $result['page'] + 1)) ?>">Suivant</a><?php endif; ?></nav>
                <?php endif; ?> <?php endif; ?>
            </section><?php endif; ?>
    </main>
    <footer>Copyright © <?= date('Y') ?> <?= e($public) ?></footer>
</body>

</html>