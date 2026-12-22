<?php require __DIR__ . '/include/header.php'; ?>

<div class="profile-page">

    <?php require __DIR__ . '/include/flash.php'; ?>

    <div class="profile-header">
        <img src="<?= e(avatar_url($user['photo'], $user['username'])) ?>" class="profile-avatar" alt="">

        <div class="profile-info">
            <h2><?= e($user['username']) ?></h2>
            <p class="profile-bio"><?= nl2br(e($user['bio'] ?: "Aucune bio pour l'instant.")) ?></p>
            <span class="profile-date">Membre depuis : <?= format_date($user['created_at'], 'd/m/Y') ?></span>
            <?php if (!$isOwner): ?>
                <div class="profile-actions">
                    <?= $isFollowing
                        ? post_button('page=friend&action=unfollow&id=' . (int) $user['id_user'], 'Ne plus suivre', 'btn secondary')
                        : post_button('page=friend&action=follow&id=' . (int) $user['id_user'], 'Suivre', 'btn primary') ?>
                    <a href="?page=messages&to=<?= (int) $user['id_user'] ?>" class="btn secondary">Écrire</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="profile-tabs">
        <button class="tab-btn active" data-tab="posts">Publications (<?= count($posts) ?>)</button>
        <button class="tab-btn" data-tab="friends">Amis</button>
        <?php if ($isOwner): ?>
            <button class="tab-btn" data-tab="settings">Paramètres</button>
        <?php endif; ?>
    </div>

    <div class="tab-content active" id="posts">
        <h3><?= $isOwner ? 'Mes publications' : 'Ses publications' ?></h3>

        <?php if (!$posts): ?>
            <p class="empty">Aucune publication pour l'instant.</p>
        <?php endif; ?>
        <?php foreach ($posts as $post): ?>
            <div class="post-card">
                <p><?= nl2br(e($post['contenu'])) ?></p>

                <?php if ($image = upload_url($post['image_url'])): ?>
                    <img src="<?= e($image) ?>" class="post-img" alt="Image du post">
                <?php endif; ?>

                <div class="post-stats">
                    <span>❤️ <?= (int) $post['like_count'] ?> J'aime</span>
                    <span>💬 <?= plural((int) $post['comment_count'], 'commentaire') ?></span>
                    <span class="date">📅 <?= format_date($post['date_publication']) ?></span>
                </div>

                <div class="post-actions">
                    <a href="index.php?page=post&action=show&id=<?= (int) $post['id_tweet'] ?>" class="btn small">Voir</a>
                    <?php if ($isOwner): ?>
                        <?= post_button('page=post&action=delete&id=' . (int) $post['id_tweet'], 'Supprimer', 'btn small danger', 'Supprimer ce post ?') ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="tab-content" id="friends">
        <?php foreach ($circles as $title => $members): ?>
            <h4><?= e($title) ?> (<?= count($members) ?>)</h4>
            <?php if (!$members): ?>
                <p class="empty">Personne pour l'instant.</p>
            <?php endif; ?>
            <div class="friends-list">
                <?php foreach ($members as $member): ?>
                    <a class="friend-card" href="?page=profile&action=show&id=<?= (int) $member['id_user'] ?>">
                        <img src="<?= e(avatar_url($member['photo'], $member['username'])) ?>" class="friend-avatar" alt="">
                        <span class="friend-name"><?= e($member['username']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($isOwner): ?>
        <div class="tab-content" id="settings">
            <h3>Paramètres du profil</h3>

            <div class="setting-block">
                <h4>Modifier mon pseudo</h4>
                <form action="index.php?page=profile&action=updatePseudo" method="post">
                    <?= csrf_field() ?>
                    <input type="text" name="username" aria-label="Pseudo" value="<?= e($user['username']) ?>" minlength="3" maxlength="50" required>
                    <button class="btn primary">Mettre à jour</button>
                </form>
            </div>

            <div class="setting-block">
                <h4>Modifier ma bio</h4>
                <form action="index.php?page=profile&action=updateBio" method="post">
                    <?= csrf_field() ?>
                    <textarea name="bio" aria-label="Bio" maxlength="255"><?= e($user['bio']) ?></textarea>
                    <button class="btn primary">Enregistrer</button>
                </form>
            </div>

            <div class="setting-block">
                <h4>Photo de profil</h4>
                <form action="index.php?page=profile&action=updateAvatar" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="file" name="avatar" aria-label="Photo" accept="image/jpeg,image/png,image/webp,image/gif" required>
                    <button class="btn primary">Changer la photo</button>
                </form>
            </div>

            <div class="setting-block">
                <h4>Supprimer mon compte</h4>
                <form action="index.php?page=profile&action=delete-account" method="post"
                      onsubmit="return confirm('Supprimer définitivement le compte, ses posts et ses messages ?')">
                    <?= csrf_field() ?>
                    <input type="password" name="password" placeholder="Mot de passe" aria-label="Mot de passe" autocomplete="current-password" required>
                    <button class="btn danger">Supprimer</button>
                </form>
            </div>
        </div>
    <?php endif; ?>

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
