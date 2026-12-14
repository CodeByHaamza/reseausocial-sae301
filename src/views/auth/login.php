<?php require __DIR__ . '/../include/header.php'; ?>

<div class="auth-container">
    <h2>Connexion</h2>
    
    <?php if (isset($error)): ?>
        <p class="auth-error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    
    <?php if (isset($_GET['success'])): ?>
        <p class="auth-success">Compte créé avec succès !</p>
    <?php endif; ?>
    
    <form action="index.php?page=login&action=submit" method="post" class="auth-form">
        <?= csrf_field() ?>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Mot de passe" required>
        <button type="submit" class="btn primary auth-btn">Se connecter</button>
    </form>
    
    <p class="auth-link">Pas encore de compte ? <a href="?page=register">Créer un compte</a></p>
</div>

<?php require __DIR__ . '/../include/footer.php'; ?>