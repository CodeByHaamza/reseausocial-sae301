<?php
require_once __DIR__ . '/../config/database.php';

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /** 🔍 Trouver par email */
    public function findByEmail(string $email)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    /** 🔍 Trouver par username */
    public function findByUsername(string $username)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    /** 🔍 Trouver par ID */
    public function findById(int $id)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id_user = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /** ➕ Créer un utilisateur */
    public function createUser(string $email, string $username, string $password): bool
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("
            INSERT INTO users (email, username, password, created_at)
            VALUES (?, ?, ?, NOW())
        ");
        return $stmt->execute([$email, $username, $hash]);
    }

    /** 🔐 Vérification login (bcrypt + migration transparente SHA-256) */
    public function verifyLogin(string $email, string $password)
    {
        $user = $this->findByEmail($email);
        if (!$user) return false;

        $stored = (string) $user['password'];
        if (str_starts_with($stored, '$2y$') || str_starts_with($stored, '$2a$') || str_starts_with($stored, '$argon2')) {
            return password_verify($password, $stored) ? $user : false;
        }

        if (hash_equals($stored, hash('sha256', $password))) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $this->db->prepare("UPDATE users SET password = ? WHERE id_user = ?")
                ->execute([$newHash, $user['id_user']]);
            return $user;
        }

        return false;
    }

    /** ✏️ Mettre à jour le username */
    public function updateUsername(int $id, string $username)
    {
        $stmt = $this->db->prepare("UPDATE users SET username = ? WHERE id_user = ?");
        return $stmt->execute([$username, $id]);
    }

    /** ✏️ Mettre à jour la bio */
    public function updateBio(int $id, string $bio)
    {
        $stmt = $this->db->prepare("UPDATE users SET bio = ? WHERE id_user = ?");
        return $stmt->execute([$bio, $id]);
    }

    /** ✏️ Mettre à jour la photo */
    public function updatePhoto(int $id, string $filename)
    {
        $stmt = $this->db->prepare("UPDATE users SET photo = ? WHERE id_user = ?");
        return $stmt->execute([$filename, $id]);
    }

    /** 🗑️ Supprimer un utilisateur */
    public function delete(int $id)
    {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id_user = ?");
        return $stmt->execute([$id]);
    }

    /** 👥 USERS QUE JE SUIS (Following) */
    public function getFollowing(int $id)
    {
        $sql = "
            SELECT u.id_user, u.username, u.photo, u.email
            FROM follows f
            JOIN users u ON u.id_user = f.followed_id
            WHERE f.follower_id = ?
            ORDER BY u.username ASC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchAll();
    }

    /** 👥 USERS QUI ME SUIVENT (Followers) */
    public function getFollowers(int $id)
    {
        $sql = "
            SELECT u.id_user, u.username, u.photo, u.email
            FROM follows f
            JOIN users u ON u.id_user = f.follower_id
            WHERE f.followed_id = ?
            ORDER BY u.username ASC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchAll();
    }

    /** 👥 AMIS MUTUELS (FOLLOW ↔ FOLLOW) */
    public function getMutualFriends(int $id)
    {
        $sql = "
            SELECT u.id_user, u.username, u.photo, u.email
            FROM follows f1
            JOIN follows f2 ON f1.followed_id = f2.follower_id
            JOIN users u ON u.id_user = f1.followed_id
            WHERE f1.follower_id = ?
              AND f2.followed_id = ?
            ORDER BY u.username ASC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id, $id]);
        return $stmt->fetchAll();
    }

    /** ✅ VÉRIFIER SI JE SUIS UN UTILISATEUR */
    public function isFollowing(int $followerId, int $followedId): bool
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count 
            FROM follows 
            WHERE follower_id = ? AND followed_id = ?
        ");
        $stmt->execute([$followerId, $followedId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }

    /** ➕ SUIVRE UN UTILISATEUR */
    public function follow(int $followerId, int $followedId): bool
    {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO follows (follower_id, followed_id, date_follow)
                VALUES (?, ?, NOW())
            ");
            return $stmt->execute([$followerId, $followedId]);
        } catch (PDOException $e) {
            // Déjà suivi (violation de contrainte unique)
            return false;
        }
    }

    /** ➖ NE PLUS SUIVRE UN UTILISATEUR */
    public function unfollow(int $followerId, int $followedId): bool
    {
        $stmt = $this->db->prepare("
            DELETE FROM follows 
            WHERE follower_id = ? AND followed_id = ?
        ");
        return $stmt->execute([$followerId, $followedId]);
    }

    /** 🔍 RECHERCHER DES UTILISATEURS */
    public function searchUsers(string $query, int $currentUserId): array
    {
        $sql = "
            SELECT id_user, username, photo, email
            FROM users
            WHERE (username LIKE ? OR email LIKE ?)
              AND id_user <> ?
            ORDER BY username
            LIMIT 10
        ";
        $stmt = $this->db->prepare($sql);
        $like = '%' . $query . '%';
        $stmt->execute([$like, $like, $currentUserId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** 📊 COMPTER LES FOLLOWERS */
    public function countFollowers(int $userId): int
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count 
            FROM follows 
            WHERE followed_id = ?
        ");
        $stmt->execute([$userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] ?? 0;
    }

    /** 📊 COMPTER LES FOLLOWING */
    public function countFollowing(int $userId): int
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count 
            FROM follows 
            WHERE follower_id = ?
        ");
        $stmt->execute([$userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] ?? 0;
    }

    /** 👤 LISTE DE TOUS LES UTILISATEURS (Admin) */
    public function getAllUsers(): array
    {
        $stmt = $this->db->prepare("
            SELECT id_user, username, email, photo, bio, created_at
            FROM users
            ORDER BY created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}