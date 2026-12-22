<?php require __DIR__ . '/include/header.php'; ?>

<?php if (current_user_id() === null): ?>

<!-- =========================
     PAGE VISITEUR (NON CONNECTÉ)
     ========================= -->
<section class="hero">
    <div class="hero-content">
        <div class="welcome-block">
            <h2 class="welcome-subtitle">Bienvenue sur</h2>
            <h1 class="welcome-logo">
                <span class="logo-blue">Social</span><span class="logo-dark">Flow</span>
            </h1>
        </div>

        <p>Un réseau social moderne développé dans le cadre de la SAÉ S3.01.</p>

        <div class="hero-buttons">
            <a href="?page=register" class="btn primary">Créer un compte</a>
            <a href="?page=login" class="btn secondary">Se connecter</a>
        </div>
    </div>

    <div class="hero-illustration">
        <img src="public/assets/images/hero.png" alt="Illustration SocialFlow">
    </div>
</section>

<section class="features">
    <h3>Fonctionnalités principales</h3>

    <div class="feature-grid">
        <div class="feature-card">
            <h4>🐦 Publier</h4>
            <p>Partage des posts courts avec texte et image.</p>
        </div>

        <div class="feature-card">
            <h4>❤️ Liker</h4>
            <p>Réagis aux posts des autres membres.</p>
        </div>

        <div class="feature-card">
            <h4>💬 Commenter</h4>
            <p>Discute sous les posts et crée du lien.</p>
        </div>

        <div class="feature-card">
            <h4>🔔 Suivre</h4>
            <p>Suis les profils qui t'intéressent vraiment.</p>
        </div>
    </div>
</section>

<?php else: ?>

<!-- =========================
     PAGE CONNECTÉ
     ========================= -->

<section class="create-post-section">
    <h2>Quoi de neuf aujourd’hui ?</h2>

    <?php require __DIR__ . '/include/flash.php'; ?>

    <form action="?page=post&action=create" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <textarea name="content" placeholder="Écris quelque chose…" maxlength="280" required></textarea>

        <div class="create-post-actions">
            <input type="file" name="image" accept="image/*">
            <button type="submit" class="btn primary">Publier</button>
        </div>
    </form>
</section>


<section class="carousel-section">
    <h3>Dernières publications</h3>

    <?php if (!empty($recentPosts)): ?>
        <div class="carousel-container">
            <?php foreach ($recentPosts as $post): ?>
                <?php $postImg = upload_url($post['image_url'] ?? null); ?>
                <div class="carousel-item">
                    <div class="post-card">

                        <div class="post-header">
                            <img src="<?= e(avatar_url($post['photo'] ?? null)) ?>" class="avatar" alt="">
                            <a href="?page=profile&action=show&id=<?= (int) $post['id_user'] ?>" class="username">
                                <?= e($post['username']) ?>
                            </a>
                        </div>

                        <p class="post-content"><?= e($post['contenu']) ?></p>

                        <?php if ($postImg): ?>
                            <img class="post-image" src="<?= e($postImg) ?>" alt="">
                        <?php endif; ?>

                        <div class="post-meta">
                            <a href="?page=post&action=show&id=<?= (int) $post['id_tweet'] ?>">
                                ❤️ <?= (int) $post['like_count'] ?> &nbsp;&nbsp; 💬 <?= (int) $post['comment_count'] ?>
                            </a>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="no-posts">Aucune publication récente.</p>
    <?php endif; ?>
</section>

<?php endif; ?>

<?php require __DIR__ . '/include/footer.php'; ?>
