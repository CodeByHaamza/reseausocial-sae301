<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>SocialFlow - Réseau social</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <link rel="stylesheet" href="public/assets/css/style.css">
    <script src="public/assets/js/main.js" defer></script>
</head>
<body>

<header class="main-header">
    <div class="container">
        <h1 class="logo">Social<span>Flow</span></h1>

        <?php $isAdmin = !empty($_SESSION['admin']['id_admin']); ?>
        <?php if (current_user_id() !== null): ?>
            <div class="search-box">
                <input type="search" id="searchUser" placeholder="Rechercher un membre…" aria-label="Rechercher un membre" autocomplete="off">
                <div id="searchResults" class="search-results"></div>
            </div>
        <?php endif; ?>

        <nav class="main-nav">
            <a href="?page=home">Accueil</a>

            <?php if (current_user_id() !== null): ?>
                <a href="?page=messages">Messages</a>
                <a href="?page=profile">Mon profil (<?= e($_SESSION['user']['username']) ?>)</a>
            <?php elseif ($isAdmin): ?>
                <a href="?page=admin">Admin</a>
            <?php else: ?>
                <a href="?page=login">Connexion</a>
                <a href="?page=register">Inscription</a>
            <?php endif; ?>
            <?php if (current_user_id() !== null || $isAdmin): ?>
                <?= post_button('page=logout', 'Déconnexion', 'btn secondary') ?>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main>
