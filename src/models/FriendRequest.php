<?php

require_once __DIR__ . '/../config/database.php';

class FriendRequest
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Enregistre une demande d'ami
     * Table attendue : friend_requests(sender_id, receiver_id, status, created_at)
     */
    public function sendFriendRequest(int $senderId, int $receiverId): bool
    {
        $sql = "
            INSERT INTO friend_requests (sender_id, receiver_id, status, created_at)
            VALUES (?, ?, 'pending', NOW())
        ";

        $stmt = $this->db->prepare($sql);

        try {
            return $stmt->execute([$senderId, $receiverId]);
        } catch (PDOException $e) {
            // Contrainte unique déjà existante par ex.
            return false;
        }
    }
}
