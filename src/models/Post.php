<?php

declare(strict_types=1);

require_once __DIR__ . '/Model.php';

class Post extends Model
{
    /** Les posts visibles : ceux que la modération a bloqués n'en font jamais partie. */
    private const VISIBLE = '
        SELECT t.*, u.username, u.photo,
               (SELECT COUNT(*) FROM likes l WHERE l.id_tweet = t.id_tweet) AS like_count,
               (SELECT COUNT(*) FROM comments c WHERE c.id_tweet = t.id_tweet) AS comment_count
        FROM tweets t
        JOIN users u ON u.id_user = t.id_user
        WHERE NOT EXISTS (SELECT 1 FROM blocked_tweets b WHERE b.id_tweet = t.id_tweet)';
    private const RECENT_FIRST = ' ORDER BY t.date_publication DESC, t.id_tweet DESC';

    public function findById(int $postId): ?array
    {
        return $this->row(self::VISIBLE . ' AND t.id_tweet = ?', [$postId]);
    }

    public function getPostsByUser(int $userId): array
    {
        return $this->rows(self::VISIBLE . ' AND t.id_user = ?' . self::RECENT_FIRST, [$userId]);
    }

    /** Les posts d'un membre et de ceux qu'il suit. */
    public function getFeed(int $userId, int $limit = 50): array
    {
        return $this->rows(self::VISIBLE . '
            AND (t.id_user = ? OR t.id_user IN (SELECT followed_id FROM follows WHERE follower_id = ?))'
            . self::RECENT_FIRST . ' LIMIT ?', [$userId, $userId, $limit]);
    }

    public function getAllPosts(int $limit = 50): array
    {
        return $this->rows(self::VISIBLE . self::RECENT_FIRST . ' LIMIT ?', [$limit]);
    }

    public function create(int $userId, string $content, ?string $image): void
    {
        $this->run('INSERT INTO tweets (id_user, contenu, image_url) VALUES (?, ?, ?)', [$userId, $content, $image]);
    }

    /** Faux si ce post n'est pas à ce membre. */
    public function delete(int $postId, int $userId): bool
    {
        return $this->run('DELETE FROM tweets WHERE id_tweet = ? AND id_user = ?', [$postId, $userId])->rowCount() === 1;
    }

    /* ------------------------------------------- likes et commentaires */

    public function hasLiked(int $postId, int $userId): bool
    {
        return $this->row('SELECT 1 FROM likes WHERE id_tweet = ? AND id_user = ?', [$postId, $userId]) !== null;
    }

    public function like(int $postId, int $userId): void
    {
        $this->run('INSERT IGNORE INTO likes (id_tweet, id_user, created_at) VALUES (?, ?, NOW())', [$postId, $userId]);
    }

    public function unlike(int $postId, int $userId): void
    {
        $this->run('DELETE FROM likes WHERE id_tweet = ? AND id_user = ?', [$postId, $userId]);
    }

    public function getComments(int $postId): array
    {
        return $this->rows('
            SELECT c.*, u.username, u.photo
            FROM comments c
            JOIN users u ON u.id_user = c.id_user
            WHERE c.id_tweet = ?
            ORDER BY c.date_commentaire DESC, c.id_comment DESC', [$postId]);
    }

    public function addComment(int $postId, int $userId, string $content): void
    {
        $this->run('INSERT INTO comments (id_tweet, id_user, contenu, date_commentaire) VALUES (?, ?, ?, NOW())', [$postId, $userId, $content]);
    }

    /* ------------------------------------------------------- modération */

    public function getBlockedPosts(): array
    {
        return $this->rows('
            SELECT b.id_tweet, b.reason, t.contenu, u.username
            FROM blocked_tweets b
            JOIN tweets t ON t.id_tweet = b.id_tweet
            JOIN users u ON u.id_user = t.id_user
            ORDER BY b.date_block DESC');
    }

    public function blockPost(int $postId, int $adminId, string $reason): void
    {
        $this->run('INSERT INTO blocked_tweets (id_tweet, id_admin, reason, date_block) VALUES (?, ?, ?, NOW())', [$postId, $adminId, $reason]);
    }

    public function unblockPost(int $postId): void
    {
        $this->run('DELETE FROM blocked_tweets WHERE id_tweet = ?', [$postId]);
    }
}
