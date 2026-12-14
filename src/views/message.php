<?php require __DIR__.'/include/header.php'; ?>

<div class="messaging-container">

    <!-- LISTE DES CONVERSATIONS -->
    <aside class="conversation-list">
        <h3>Discussions</h3>

        <?php foreach ($conversationList as $conv):
            $uid = (int) $conv['other_user'];
            $u = $userModel->findById($uid);
            if (!$u) continue;
        ?>
            <a href="?page=messages&to=<?= $uid ?>"
               class="conversation-item <?= ($target == $uid) ? 'active' : '' ?>">
                <img src="<?= htmlspecialchars(avatar_url($u['photo'] ?? null)) ?>" class="avatar-small" alt="">
                <span><?= htmlspecialchars($u['username']) ?></span>
            </a>
        <?php endforeach; ?>
    </aside>


    <!-- FENÊTRE DE DISCUSSION -->
    <section class="chat-section">

        <?php if ($targetUser): ?>
            <div class="chat-header">
                <img src="<?= htmlspecialchars(avatar_url($targetUser['photo'] ?? null)) ?>" class="avatar-small" alt="">
                <span><?= htmlspecialchars($targetUser['username']) ?></span>
            </div>

            <div class="chat-messages" id="chatMessages"></div>

            <form id="sendForm" class="chat-input">
                <input type="hidden" id="toUser" value="<?= (int) $target ?>">
                <input type="text" id="messageInput" placeholder="Écrire un message..." autocomplete="off">
                <button type="submit">Envoyer</button>
            </form>

        <?php else: ?>
            <p class="empty-chat">Sélectionne une discussion à gauche.</p>
        <?php endif; ?>

    </section>

</div>

<script>window.currentUserId = <?= (int) $currentUser ?>;</script>
<script src="public/assets/js/messages.js"></script>

<?php require __DIR__.'/include/footer.php'; ?>
