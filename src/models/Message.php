<?php
require_once __DIR__ . '/../config/database.php';

class Message
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // Récupère la liste des conversations
    public function getConversationsList(int $userId): array
    {
        // J'ai renommé l'alias 'user_id' en 'other_user' pour matcher ta vue
        $stmt = $this->db->prepare("
            SELECT 
                CASE 
                    WHEN m.sender_id = ? THEN m.receiver_id
                    ELSE m.sender_id
                END as other_user, -- <--- C'est ici que ça change pour ta vue
                MAX(m.date_envoi) as last_message_time
            FROM messages m
            WHERE m.sender_id = ? OR m.receiver_id = ?
            GROUP BY other_user
            ORDER BY last_message_time DESC
        ");
        
        $stmt->execute([$userId, $userId, $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupère la conversation (utilisé par le JS)
    public function getConversation(int $user1Id, int $user2Id): array
    {
        $stmt = $this->db->prepare("
            SELECT m.*, 
                   u.username as sender_username,
                   u.photo as sender_photo
            FROM messages m
            JOIN users u ON u.id_user = m.sender_id
            WHERE (m.sender_id = ? AND m.receiver_id = ?)
               OR (m.sender_id = ? AND m.receiver_id = ?)
            ORDER BY m.date_envoi ASC
        ");
        $stmt->execute([$user1Id, $user2Id, $user2Id, $user1Id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function sendMessage(int $senderId, int $receiverId, string $content): bool
    {
        if (empty(trim($content))) return false;

        $stmt = $this->db->prepare("
            INSERT INTO messages (sender_id, receiver_id, contenu, date_envoi)
            VALUES (?, ?, ?, NOW())
        ");
        return $stmt->execute([$senderId, $receiverId, $content]);
    }
}