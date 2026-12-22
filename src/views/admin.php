<?php require __DIR__ . '/include/header.php'; ?>

<section class="admin-dashboard" style="max-width: 980px; margin: 2rem auto; padding: 0 1rem;">
    <h2>Tableau de bord Administration</h2>

    <h3>Publications récentes</h3>
    <div style="display: grid; gap: 1rem; margin-bottom: 2rem;">
        <?php foreach ($posts as $post): ?>
            <div class="post-card" style="display:flex; justify-content:space-between; align-items:center; gap:1rem;">
                <div>
                    <strong>@<?= e($post['username']) ?></strong>
                    <p><?= e($post['contenu']) ?></p>
                </div>
                <?= post_button('page=admin&action=block-post&id=' . (int) $post['id_tweet'], 'Bloquer', 'btn secondary') ?>
            </div>
        <?php endforeach; ?>
    </div>

    <h3>Publications bloquées</h3>
    <?php if (empty($blockedPosts)): ?>
        <p>Aucune publication bloquée.</p>
    <?php else: ?>
        <div style="display: grid; gap: 1rem; margin-bottom: 2rem;">
            <?php foreach ($blockedPosts as $bp): ?>
                <div class="post-card" style="display:flex; justify-content:space-between; align-items:center; gap:1rem;">
                    <div>
                        <strong>@<?= e($bp['username']) ?></strong>
                        <p><?= e($bp['contenu']) ?></p>
                        <small>Motif : <?= e($bp['reason']) ?></small>
                    </div>
                    <?= post_button('page=admin&action=unblock-post&id=' . (int) $bp['id_tweet'], 'Débloquer', 'btn primary') ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <h3>Utilisateurs inscrits (<?= count($users) ?>)</h3>
    <ul>
        <?php foreach ($users as $u): ?>
            <li><strong>@<?= e($u['username']) ?></strong> — <?= e($u['email']) ?></li>
        <?php endforeach; ?>
    </ul>
</section>

<?php require __DIR__ . '/include/footer.php'; ?>
