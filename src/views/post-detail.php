<?php require __DIR__ . '/include/header.php'; ?>

<div class="post-detail-page">
    
    <!-- Post principal -->
    <div class="post-card-detail">
        
        <!-- En-tête du post -->
        <div class="post-header">
            <img src="<?= e(avatar_url($post['photo'], $post['username'])) ?>" 
                 class="post-avatar" 
                 alt="Avatar">
            <div>
                <a href="index.php?page=profile&action=show&id=<?= $post['id_user'] ?>" class="post-author">
                    <strong><?= e($post['username']) ?></strong>
                </a>
                <span class="post-date"><?= format_date($post['date_publication']) ?></span>
            </div>
        </div>
        
        <!-- Contenu du post -->
        <div class="post-content">
            <p><?= nl2br(e($post['contenu'])) ?></p>
            
            <?php $detailImg = upload_url($post['image_url'] ?? null); ?>
            <?php if ($detailImg): ?>
                <img src="<?= e($detailImg) ?>" 
                     class="post-image" 
                     alt="Image du post">
            <?php endif; ?>
        </div>
        
        <!-- Statistiques -->
        <div class="post-stats">
            <span>❤️ <?= $post['like_count'] ?? 0 ?> J'aime</span>
            <span>💬 <?= plural((int) $post['comment_count'], 'commentaire') ?></span>
        </div>
        
        <!-- Actions -->
        <div class="post-actions">
            <?php $target = '&id=' . (int) $post['id_tweet']; ?>
            <?= $hasLiked
                ? post_button("page=post&action=unlike$target", "❤️ Je n'aime plus", 'btn-action liked')
                : post_button("page=post&action=like$target", "🤍 J'aime", 'btn-action') ?>
            <?php if ((int) $post['id_user'] === current_user_id()): ?>
                <?= post_button("page=post&action=delete$target", '🗑️ Supprimer', 'btn-action danger', 'Supprimer ce post ?') ?>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Section commentaires -->
    <div class="comments-section">
        <h3>Commentaires (<?= count($comments) ?>)</h3>
        
        <!-- Formulaire d'ajout de commentaire -->
        <div class="comment-form">
            <?php require __DIR__ . '/include/flash.php'; ?>

            <form action="index.php?page=post&action=comment&id=<?= $post['id_tweet'] ?>" method="post">
                <?= csrf_field() ?>
                <textarea name="comment" 
                          placeholder="Ajouter un commentaire..." 
                          maxlength="500" 
                          rows="3"
                          required></textarea>
                <button type="submit" class="btn primary">Commenter</button>
            </form>
        </div>
        
        <!-- Liste des commentaires -->
        <div class="comments-list">
            <?php if (empty($comments)): ?>
                <p class="empty">Aucun commentaire pour l'instant.</p>
            <?php else: ?>
                <?php foreach ($comments as $comment): ?>
                    <div class="comment-card">
                        <img src="<?= e(avatar_url($comment['photo'], $comment['username'])) ?>" 
                             class="comment-avatar" 
                             alt="Avatar">
                        <div class="comment-body">
                            <div class="comment-header">
                                <a href="index.php?page=profile&action=show&id=<?= $comment['id_user'] ?>">
                                    <strong><?= e($comment['username']) ?></strong>
                                </a>
                                <span class="comment-date">
                                    <?= format_date($comment['date_commentaire']) ?>
                                </span>
                            </div>
                            <p class="comment-text"><?= nl2br(e($comment['contenu'])) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
</div>

<style>
.post-detail-page {
    max-width: 700px;
    margin: 2rem auto;
    padding: 0 1rem;
}

.post-card-detail {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-bottom: 2rem;
}

.post-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1rem;
}

.post-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
}

.post-author {
    text-decoration: none;
    color: #1a1a1a;
}

.post-author:hover {
    text-decoration: underline;
}

.post-date {
    color: #666;
    font-size: 0.875rem;
}

.post-content p {
    font-size: 1.125rem;
    line-height: 1.6;
    margin: 1rem 0;
}

.post-image {
    max-width: 100%;
    border-radius: 8px;
    margin: 1rem 0;
}

.post-stats {
    display: flex;
    gap: 1.5rem;
    padding: 1rem 0;
    border-top: 1px solid #eee;
    border-bottom: 1px solid #eee;
    color: #666;
    font-size: 0.875rem;
}

.post-actions {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
}

.btn-action {
    padding: 0.5rem 1rem;
    border: none;
    border-radius: 6px;
    background: #f0f0f0;
    color: #333;
    text-decoration: none;
    cursor: pointer;
    font-size: 0.9rem;
    transition: all 0.2s;
}

.btn-action:hover {
    background: #e0e0e0;
}

.btn-action.liked {
    background: #ffe0e0;
    color: #d32f2f;
}

.btn-action.danger {
    background: #ffebee;
    color: #d32f2f;
}

.btn-action.danger:hover {
    background: #ffcdd2;
}

.comments-section {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.comments-section h3 {
    margin-bottom: 1.5rem;
}

.comment-form textarea {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-family: inherit;
    resize: vertical;
    margin-bottom: 0.75rem;
}

.comment-form button {
    padding: 0.75rem 1.5rem;
}

.comments-list {
    margin-top: 1.5rem;
}

.comment-card {
    display: flex;
    gap: 1rem;
    padding: 1rem 0;
    border-bottom: 1px solid #eee;
}

.comment-card:last-child {
    border-bottom: none;
}

.comment-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    flex-shrink: 0;
}

.comment-body {
    flex: 1;
}

.comment-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 0.5rem;
}

.comment-header a {
    text-decoration: none;
    color: #1a1a1a;
}

.comment-header a:hover {
    text-decoration: underline;
}

.comment-date {
    color: #999;
    font-size: 0.875rem;
}

.comment-text {
    line-height: 1.5;
    color: #333;
}

.empty {
    text-align: center;
    color: #999;
    padding: 2rem;
    font-style: italic;
}

.error {
    background: #ffebee;
    color: #d32f2f;
    padding: 0.75rem;
    border-radius: 6px;
    margin-bottom: 1rem;
}

.success {
    background: #e8f5e9;
    color: #2e7d32;
    padding: 0.75rem;
    border-radius: 6px;
    margin-bottom: 1rem;
}
</style>

<?php require __DIR__ . '/include/footer.php'; ?>
