<?php

declare(strict_types=1);

require_once __DIR__ . '/Model.php';

class User extends Model
{
    private const NAME_MIN = 3;
    private const NAME_MAX = 50;

    public function findById(int $id): ?array
    {
        return $this->row('SELECT * FROM users WHERE id_user = ?', [$id]);
    }

    public function findByEmail(string $email): ?array
    {
        return $this->row('SELECT * FROM users WHERE email = ?', [$email]);
    }

    /** Pourquoi ce pseudo est refusé, ou null s'il convient. */
    public function usernameError(string $username, ?int $ownId = null): ?string
    {
        $length = mb_strlen($username);
        if ($length < self::NAME_MIN || $length > self::NAME_MAX) {
            return 'Le pseudo doit faire de ' . self::NAME_MIN . ' à ' . self::NAME_MAX . ' caractères.';
        }
        $taken = $this->row('SELECT 1 FROM users WHERE username = ? AND id_user <> ?', [$username, $ownId ?? 0]);
        return $taken ? 'Ce pseudo est déjà pris.' : null;
    }

    public function verifyLogin(string $email, string $password): ?array
    {
        $user = $this->findByEmail($email);
        return $user && $this->checkPassword($user, $password, 'users', 'id_user') ? $user : null;
    }

    public function createUser(string $email, string $username, string $password): void
    {
        $this->run('INSERT INTO users (email, username, password) VALUES (?, ?, ?)', [$email, $username, password_hash($password, PASSWORD_DEFAULT)]);
    }

    public function updateUsername(int $id, string $username): void
    {
        $this->run('UPDATE users SET username = ? WHERE id_user = ?', [$username, $id]);
    }

    public function updateBio(int $id, string $bio): void
    {
        $this->run('UPDATE users SET bio = ? WHERE id_user = ?', [$bio, $id]);
    }

    public function updatePhoto(int $id, string $filename): void
    {
        $this->run('UPDATE users SET photo = ? WHERE id_user = ?', [$filename, $id]);
    }

    public function delete(int $id): void
    {
        $this->run('DELETE FROM users WHERE id_user = ?', [$id]);
    }

    /* ----------------------------------------------------- abonnements */

    public function getFollowing(int $id): array
    {
        return $this->rows('
            SELECT u.id_user, u.username, u.photo
            FROM follows f JOIN users u ON u.id_user = f.followed_id
            WHERE f.follower_id = ? ORDER BY u.username', [$id]);
    }

    public function getFollowers(int $id): array
    {
        return $this->rows('
            SELECT u.id_user, u.username, u.photo
            FROM follows f JOIN users u ON u.id_user = f.follower_id
            WHERE f.followed_id = ? ORDER BY u.username', [$id]);
    }

    /** Ceux qu'il suit et qui le suivent aussi. */
    public function getMutualFriends(int $id): array
    {
        return $this->rows('
            SELECT u.id_user, u.username, u.photo
            FROM follows f
            JOIN follows back ON back.follower_id = f.followed_id AND back.followed_id = f.follower_id
            JOIN users u ON u.id_user = f.followed_id
            WHERE f.follower_id = ? ORDER BY u.username', [$id]);
    }

    public function isFollowing(int $followerId, int $followedId): bool
    {
        return $this->row('SELECT 1 FROM follows WHERE follower_id = ? AND followed_id = ?', [$followerId, $followedId]) !== null;
    }

    public function follow(int $followerId, int $followedId): void
    {
        $this->run('INSERT IGNORE INTO follows (follower_id, followed_id, date_follow) VALUES (?, ?, NOW())', [$followerId, $followedId]);
    }

    public function unfollow(int $followerId, int $followedId): void
    {
        $this->run('DELETE FROM follows WHERE follower_id = ? AND followed_id = ?', [$followerId, $followedId]);
    }

    /* ------------------------------------------------------- recherche */

    /** Par pseudo seulement : chercher par email le révélerait. */
    public function searchUsers(string $query, int $exceptId): array
    {
        return $this->rows('
            SELECT id_user, username, photo FROM users
            WHERE username LIKE ? AND id_user <> ?
            ORDER BY username LIMIT 10', ['%' . addcslashes($query, '%_\\') . '%', $exceptId]);
    }

    public function getAllUsers(): array
    {
        return $this->rows('SELECT id_user, username, email FROM users ORDER BY created_at DESC');
    }
}
