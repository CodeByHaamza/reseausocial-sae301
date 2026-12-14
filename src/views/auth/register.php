<?php require __DIR__ . '/../include/header.php'; ?>

<div class="auth-container">
    <h2>Créer un compte</h2>
    
    <?php if (isset($error)): ?>
        <p class="auth-error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    
    <form action="index.php?page=register&action=submit" method="post" class="auth-form">
        <?= csrf_field() ?>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="username" placeholder="Nom d'utilisateur" required>
        <input type="password" name="password" placeholder="Mot de passe (min. 6 caractères)" required>
        <button type="submit" class="btn primary auth-btn">S'inscrire</button>
    </form>
    
    <p class="auth-link">Déjà un compte ? <a href="?page=login">Se connecter</a></p>
</div>

<?php require __DIR__ . '/../include/footer.php'; ?>