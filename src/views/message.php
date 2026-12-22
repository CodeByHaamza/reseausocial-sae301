<?php require __DIR__.'/include/header.php'; ?>

<div class="messaging-container">

    <!-- LISTE DES CONVERSATIONS -->
    <aside class="conversation-list">
        <h3>Discussions</h3>

        <?php foreach ($conversations as $contact): ?>
            <a href="?page=messages&to=<?= (int) $contact['id_user'] ?>"
               class="conversation-item <?= $contact['id_user'] === ($targetUser['id_user'] ?? null) ? 'active' : '' ?>">
                <img src="<?= e(avatar_url($contact['photo'], $contact['username'])) ?>" class="avatar-small" alt="">
                <span><?= e($contact['username']) ?></span>
            </a>
        <?php endforeach; ?>
    </aside>


    <!-- FENÊTRE DE DISCUSSION -->
    <section class="chat-section">

        <?php if ($targetUser): ?>
            <div class="chat-header">
                <img src="<?= e(avatar_url($targetUser['photo'], $targetUser['username'])) ?>" class="avatar-small" alt="">
                <span><?= e($targetUser['username']) ?></span>
            </div>

            <div class="chat-messages" id="chatMessages"></div>

            <form id="sendForm" class="chat-input">
                <input type="hidden" id="toUser" value="<?= (int) $targetUser['id_user'] ?>">
                <input type="text" id="messageInput" placeholder="Écrire un message…" aria-label="Message" maxlength="1000" autocomplete="off">
                <button type="submit">Envoyer</button>
            </form>

        <?php else: ?>
            <p class="empty-chat">Sélectionne une discussion à gauche.</p>
        <?php endif; ?>

    </section>

</div>

<script src="public/assets/js/messages.js"></script>

<?php require __DIR__.'/include/footer.php'; ?>
