<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>SocialFlow - Réseau social</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="public/assets/css/style.css">
<script src="public/assets/js/main.js"></script>
</head>
<body>

<header class="main-header">
    <div class="container">
        <h1 class="logo">Social<span>Flow</span></h1>

         <div class="search-box">
            <input type="text" id="searchUser" placeholder="Rechercher un utilisateur...">
            <div id="searchResults" class="search-results"></div>
        </div>

        <nav class="main-nav">
            <a href="?page=home">Accueil</a>

            <?php if (!isset($_SESSION['user']['id_user'])): ?>
                <!-- 🔓 Utilisateur NON connecté -->
                <a href="?page=login">Connexion</a>
                <a href="?page=register">Inscription</a>

            <?php else: ?>
                <!-- 🔐 Utilisateur connecté -->
                <a href="?page=messages">Messages</a>
                <a href="?page=profile">Mon profil (<?= htmlspecialchars($_SESSION['user']['username']) ?>)</a>
                <a href="?page=logout" class="btn secondary">Déconnexion</a>
            <?php endif; ?>

            <?php if (!empty($_SESSION['admin']['id_admin'])): ?>
                <a href="?page=admin&action=dashboard">Admin</a>
                <a href="?page=logout" class="btn secondary">Déconnexion</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main>
