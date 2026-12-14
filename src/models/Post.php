<?php
require_once __DIR__ . '/../config/database.php'; // IMPORTANT : respect casse Linux

class Post
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Récupère tous les posts d'un utilisateur
     */
    public function getPostsByUser($userId)
    {
        $stmt = $this->db->prepare("
            SELECT t.*, u.username, u.photo, u.bio,
                   COUNT(DISTINCT l.id_like) as like_count,
                   COUNT(DISTINCT c.id_comment) as comment_count
            FROM tweets t
            INNER JOIN users u ON t.id_user = u.id_user
            LEFT JOIN likes l ON t.id_tweet = l.id_tweet
            LEFT JOIN comments c ON t.id_tweet = c.id_tweet
            WHERE t.id_user = ?
            GROUP BY t.id_tweet
            ORDER BY t.date_publication DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère le fil d'actualité (posts des utilisateurs suivis + propres posts)
     */
    public function getFeed($userId, $limit = 50)
    {
        $stmt = $this->db->prepare("
            SELECT t.*, u.username, u.photo,
                   COUNT(DISTINCT l.id_like) as like_count,
                   COUNT(DISTINCT c.id_comment) as comment_count,
                   EXISTS(
                       SELECT 1 FROM likes
                       WHERE likes.id_tweet = t.id_tweet
                       AND likes.id_user = ?
                   ) as user_liked
            FROM tweets t
            INNER JOIN users u ON t.id_user = u.id_user
            LEFT JOIN likes l ON t.id_tweet = l.id_tweet
            LEFT JOIN comments c ON t.id_tweet = c.id_tweet
            WHERE (t.id_user IN (
                SELECT followed_id FROM follows WHERE follower_id = ?
            )
            OR t.id_user = ?)
            AND t.id_tweet NOT IN (SELECT id_tweet FROM blocked_tweets)
            GROUP BY t.id_tweet
            ORDER BY t.date_publication DESC
            LIMIT ?
        ");
        $stmt->bindValue(1, (int) $userId, PDO::PARAM_INT);
        $stmt->bindValue(2, (int) $userId, PDO::PARAM_INT);
        $stmt->bindValue(3, (int) $userId, PDO::PARAM_INT);
        $stmt->bindValue(4, (int) $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère tous les posts (pour admin ou page d'exploration)
     */
    public function getAllPosts($limit = 50, $offset = 0)
    {
        $stmt = $this->db->prepare("
            SELECT t.*, u.username, u.photo,
                   COUNT(DISTINCT l.id_like) as like_count,
                   COUNT(DISTINCT c.id_comment) as comment_count
            FROM tweets t
            INNER JOIN users u ON t.id_user = u.id_user
            LEFT JOIN likes l ON t.id_tweet = l.id_tweet
            LEFT JOIN comments c ON t.id_tweet = c.id_tweet
            WHERE t.id_tweet NOT IN (SELECT id_tweet FROM blocked_tweets)
            GROUP BY t.id_tweet
            ORDER BY t.date_publication DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->bindValue(1, (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(2, (int) $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Crée un nouveau post
     */
    public function create($userId, $content, $imageUrl = null)
    {
        $stmt = $this->db->prepare("
            INSERT INTO tweets (id_user, contenu, image_url, date_publication)
            VALUES (?, ?, ?, NOW())
        ");

        if ($stmt->execute([$userId, $content, $imageUrl])) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Récupère un post par son ID
     */
    public function findById($postId)
    {
        $stmt = $this->db->prepare("
            SELECT t.*, u.username, u.photo, u.bio,
                   COUNT(DISTINCT l.id_like) as like_count,
                   COUNT(DISTINCT c.id_comment) as comment_count
            FROM tweets t
            INNER JOIN users u ON t.id_user = u.id_user
            LEFT JOIN likes l ON t.id_tweet = l.id_tweet
            LEFT JOIN comments c ON t.id_tweet = c.id_tweet
            WHERE t.id_tweet = ?
            GROUP BY t.id_tweet
        ");
        $stmt->execute([$postId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Supprime un post
     */
    public function delete($postId, $userId)
    {
        $stmt = $this->db->prepare("
            DELETE FROM tweets
            WHERE id_tweet = ? AND id_user = ?
        ");
        return $stmt->execute([$postId, $userId]);
    }

    /**
     * Met à jour le contenu d'un post
     */
    public function update($postId, $userId, $content)
    {
        $stmt = $this->db->prepare("
            UPDATE tweets
            SET contenu = ?
            WHERE id_tweet = ? AND id_user = ?
        ");
        return $stmt->execute([$content, $postId, $userId]);
    }

    /**
     * Compte le nombre de posts d'un utilisateur
     */
    public function countByUser($userId)
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count
            FROM tweets
            WHERE id_user = ?
        ");
        $stmt->execute([$userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] ?? 0;
    }

    /**
     * Récupère les commentaires d'un post
     */
    public function getComments($postId)
    {
        $stmt = $this->db->prepare("
            SELECT c.*, u.username, u.photo
            FROM comments c
            INNER JOIN users u ON c.id_user = u.id_user
            WHERE c.id_tweet = ?
            ORDER BY c.date_commentaire DESC
        ");
        $stmt->execute([$postId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ajoute un commentaire à un post
     */
    public function addComment($postId, $userId, $content)
    {
        $stmt = $this->db->prepare("
            INSERT INTO comments (id_user, id_tweet, contenu, date_commentaire)
            VALUES (?, ?, ?, NOW())
        ");
        return $stmt->execute([$userId, $postId, $content]);
    }

    /**
     * Like un post
     */
    public function like($postId, $userId)
    {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO likes (id_user, id_tweet, created_at)
                VALUES (?, ?, NOW())
            ");
            return $stmt->execute([$userId, $postId]);
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Unlike un post
     */
    public function unlike($postId, $userId)
    {
        $stmt = $this->db->prepare("
            DELETE FROM likes
            WHERE id_user = ? AND id_tweet = ?
        ");
        return $stmt->execute([$userId, $postId]);
    }

    /**
     * Vérifie si un utilisateur a liké un post
     */
    public function hasLiked($postId, $userId)
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count
            FROM likes
            WHERE id_user = ? AND id_tweet = ?
        ");
        $stmt->execute([$userId, $postId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }

    /**
     * Recherche des posts
     */
    public function search($query, $limit = 50)
    {
        $stmt = $this->db->prepare("
            SELECT t.*, u.username, u.photo,
                   COUNT(DISTINCT l.id_like) as like_count,
                   COUNT(DISTINCT c.id_comment) as comment_count
            FROM tweets t
            INNER JOIN users u ON t.id_user = u.id_user
            LEFT JOIN likes l ON t.id_tweet = l.id_tweet
            LEFT JOIN comments c ON t.id_tweet = c.id_tweet
            WHERE t.contenu LIKE ? OR u.username LIKE ?
            GROUP BY t.id_tweet
            ORDER BY t.date_publication DESC
            LIMIT ?
        ");
        $searchTerm = '%' . $query . '%';
        $stmt->bindValue(1, $searchTerm, PDO::PARAM_STR);
        $stmt->bindValue(2, $searchTerm, PDO::PARAM_STR);
        $stmt->bindValue(3, (int) $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère les posts bloqués (pour admin)
     */
    public function getBlockedPosts()
    {
        $stmt = $this->db->prepare("
            SELECT bt.*, t.contenu, t.date_publication,
                   u.username as author_username,
                   a.email as admin_email
            FROM blocked_tweets bt
            INNER JOIN tweets t ON bt.id_tweet = t.id_tweet
            INNER JOIN users u ON t.id_user = u.id_user
            INNER JOIN admins a ON bt.id_admin = a.id_admin
            ORDER BY bt.date_block DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Bloque un post (admin)
     */
    public function blockPost($postId, $adminId, $reason = null)
    {
        $stmt = $this->db->prepare("
            INSERT INTO blocked_tweets (id_tweet, id_admin, reason, date_block)
            VALUES (?, ?, ?, NOW())
        ");
        return $stmt->execute([$postId, $adminId, $reason]);
    }

    /**
     * Vérifie si un post est bloqué
     */
    public function isBlocked($postId)
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count
            FROM blocked_tweets
            WHERE id_tweet = ?
        ");
        $stmt->execute([$postId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }
}
