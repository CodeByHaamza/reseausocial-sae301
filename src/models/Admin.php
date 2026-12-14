<?php
require_once __DIR__ . '/../config/database.php';

class Admin
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function findByEmail(string $email): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM admins WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function verifyLogin(string $email, string $password): array|false
    {
        $admin = $this->findByEmail($email);
        if (!$admin) {
            return false;
        }

        $stored = (string) $admin['password'];
        if (str_starts_with($stored, '$2y$') || str_starts_with($stored, '$2a$') || str_starts_with($stored, '$argon2')) {
            return password_verify($password, $stored) ? $admin : false;
        }

        if (hash_equals($stored, hash('sha256', $password))) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $this->db->prepare('UPDATE admins SET password = ? WHERE id_admin = ?')
                ->execute([$newHash, $admin['id_admin']]);
            return $admin;
        }

        return false;
    }

    public function unblockPost(int $postId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM blocked_tweets WHERE id_tweet = ?');
        return $stmt->execute([$postId]);
    }
}
