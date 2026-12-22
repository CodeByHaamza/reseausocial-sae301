<?php require __DIR__ . '/include/header.php'; ?>

<section class="auth-container">
    <h2>Erreur <?= (int) $code ?></h2>
    <p><?= e($message) ?></p>
    <a href="index.php?page=home" class="btn primary">Retour à l'accueil</a>
</section>

<?php require __DIR__ . '/include/footer.php'; ?>
