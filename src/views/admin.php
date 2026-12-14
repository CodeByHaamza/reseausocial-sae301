<?php require __DIR__ . '/include/header.php'; ?>

<section class="admin-dashboard" style="max-width: 980px; margin: 2rem auto; padding: 0 1rem;">
    <h2>Tableau de bord Administration</h2>

    <h3>Publications récentes</h3>
    <div style="display: grid; gap: 1rem; margin-bottom: 2rem;">
        <?php foreach ($posts as $post): ?>
            <div class="post-card" style="display:flex; justify-content:space-between; align-items:center; gap:1rem;">
                <div>
                    <strong>@<?= htmlspecialchars($post['username']) ?></strong>
                    <p><?= htmlspecialchars($post['contenu']) ?></p>
                </div>
                <form method="post" action="index.php?page=admin&action=block-post&id=<?= (int) $post['id_tweet'] ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn secondary">Bloquer</button>
                </form>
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
                        <strong>@<?= htmlspecialchars($bp['author_username']) ?></strong>
                        <p><?= htmlspecialchars($bp['contenu']) ?></p>
                        <small>Motif : <?= htmlspecialchars($bp['reason'] ?? 'Modéré') ?></small>
                    </div>
                    <a href="index.php?page=admin&action=unblock-post&id=<?= (int) $bp['id_tweet'] ?>" class="btn primary">Débloquer</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <h3>Utilisateurs inscrits (<?= count($users) ?>)</h3>
    <ul>
        <?php foreach ($users as $u): ?>
            <li><strong>@<?= htmlspecialchars($u['username']) ?></strong> — <?= htmlspecialchars($u['email']) ?></li>
        <?php endforeach; ?>
    </ul>
</section>

<?php require __DIR__ . '/include/footer.php'; ?>
