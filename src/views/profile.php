<?php require __DIR__ . '/include/header.php'; ?>

<div class="profile-page">

    <div class="profile-header">
        <img src="<?= htmlspecialchars(avatar_url($user['photo'] ?? null)) ?>" 
             class="profile-avatar" alt="Avatar">

        <div class="profile-info">
            <h2><?= htmlspecialchars($user['username']) ?></h2>
            <p class="profile-bio">
                <?= nl2br(htmlspecialchars($user['bio'] ?? "Aucune bio pour l'instant.")) ?>
            </p>
            <span class="profile-date">
                Membre depuis : <?= date("d/m/Y", strtotime($user['created_at'])) ?>
            </span>
        </div>
    </div>

    <!-- NAV TABS -->
    <div class="profile-tabs">
        <button class="tab-btn active" data-tab="posts">Publications</button>
        <button class="tab-btn" data-tab="settings">Paramètres</button>
        <button class="tab-btn" data-tab="friends">Amis</button>
    </div>

    <!-- ------------------------ -->
    <!--       TAB : POSTS        -->
    <!-- ------------------------ -->
    <div class="tab-content active" id="posts">

        <h3>Mes publications</h3>

        <?php if (empty($posts)): ?>
            <p class="empty">Vous n'avez encore rien publié.</p>
        <?php else: ?>
            <?php foreach ($posts as $p): ?>
                <div class="post-card">
                    <!-- Affichage du contenu (pas de titre dans ta BDD) -->
                    <p><?= htmlspecialchars($p['contenu'] ?? '') ?></p>

                    <!-- Image si elle existe -->
                    <?php $pImg = post_image_url($p['image_url'] ?? null); ?>
                    <?php if ($pImg): ?>
                        <img src="<?= htmlspecialchars($pImg) ?>" class="post-img" alt="Image du post">
                    <?php endif; ?>

                    <!-- Statistiques du post -->
                    <div class="post-stats">
                        <span>❤️ <?= $p['like_count'] ?? 0 ?> likes</span>
                        <span>💬 <?= $p['comment_count'] ?? 0 ?> commentaires</span>
                        <span class="date">📅 <?= date('d/m/Y à H:i', strtotime($p['date_publication'])) ?></span>
                    </div>

                    <!-- Actions -->
                    <div class="post-actions">
                        <a href="index.php?page=post&action=show&id=<?= $p['id_tweet'] ?>" class="btn small">Voir</a>
                        <a href="index.php?page=post&action=delete&id=<?= $p['id_tweet'] ?>" 
                           class="btn small danger" 
                           onclick="return confirm('Supprimer ce post ?')">Supprimer</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

    </div>

    <!-- ------------------------ -->
    <!--     TAB : SETTINGS       -->
    <!-- ------------------------ -->
    <div class="tab-content" id="settings">

        <h3>Paramètres du profil</h3>

        <!-- Messages de feedback -->
        <?php if (isset($_SESSION['success'])): ?>
            <p class="success"><?= htmlspecialchars($_SESSION['success']) ?></p>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <p class="error"><?= htmlspecialchars($_SESSION['error']) ?></p>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- Modifier pseudo -->
        <div class="setting-block">
            <h4>Modifier mon pseudo</h4>
            <form action="index.php?page=profile&action=updatePseudo" method="post">
                <?= csrf_field() ?>
                <input type="text" name="username" placeholder="Nouveau pseudo" value="<?= htmlspecialchars($user['username']) ?>" required>
                <button class="btn primary">Mettre à jour</button>
            </form>
        </div>

        <!-- Modifier bio -->
        <div class="setting-block">
            <h4>Modifier ma bio</h4>
            <form action="index.php?page=profile&action=updateBio" method="post">
                <?= csrf_field() ?>
                <textarea name="bio" placeholder="Nouvelle bio..." maxlength="255"><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
                <button class="btn primary">Enregistrer</button>
            </form>
        </div>

        <!-- Modifier photo -->
        <div class="setting-block">
            <h4>Photo de profil</h4>
            <form action="index.php?page=profile&action=updateAvatar" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="file" name="avatar" accept="image/*" required>
                <button class="btn primary">Changer la photo</button>
            </form>
        </div>

    </div>

    <!-- ------------------------ -->
    <!--       TAB : AMIS         -->
    <!-- ------------------------ -->
    <div class="tab-content" id="friends">
        <h3>Mes amis</h3>

        <h4>Amis mutuels</h4>
        <?php if (empty($mutual)): ?>
            <p class="empty">Aucun ami mutuel.</p>
        <?php else: ?>
            <div class="friends-list">
                <?php foreach ($mutual as $m): ?>
                    <div class="friend-card">
                        <img src="public/assets/uploads/pp/<?= $m['photo'] ?? 'default.png' ?>" class="friend-avatar">
                        <div>
                            <p class="friend-name"><?= htmlspecialchars($m['username']) ?></p>
                            <p class="friend-email"><?= htmlspecialchars($m['email']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <h4>Je les suis</h4>
        <?php if (empty($following)): ?>
            <p class="empty">Vous ne suivez encore personne.</p>
        <?php else: ?>
            <div class="friends-list">
                <?php foreach ($following as $f): ?>
                    <div class="friend-card">
                        <img src="public/assets/uploads/pp/<?= $f['photo'] ?? 'default.png' ?>" class="friend-avatar">
                        <div>
                            <p class="friend-name"><?= htmlspecialchars($f['username']) ?></p>
                            <p class="friend-email"><?= htmlspecialchars($f['email']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <h4>Ils me suivent</h4>
        <?php if (empty($followers)): ?>
            <p class="empty">Personne ne vous suit encore.</p>
        <?php else: ?>
            <div class="friends-list">
                <?php foreach ($followers as $f): ?>
                    <div class="friend-card">
                        <img src="public/assets/uploads/pp/<?= $f['photo'] ?? 'default.png' ?>" class="friend-avatar">
                        <div>
                            <p class="friend-name"><?= htmlspecialchars($f['username']) ?></p>
                            <p class="friend-email"><?= htmlspecialchars($f['email']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

</div>

<script>
    // Gestion des onglets
    const tabs = document.querySelectorAll(".tab-btn");
    const contents = document.querySelectorAll(".tab-content");

    tabs.forEach(btn =>
        btn.addEventListener("click", () => {
            tabs.forEach(b => b.classList.remove("active"));
            contents.forEach(c => c.classList.remove("active"));

            btn.classList.add("active");
            document.getElementById(btn.dataset.tab).classList.add("active");
        })
    );
</script>

<?php require __DIR__ . '/include/footer.php'; ?>