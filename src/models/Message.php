<?php

declare(strict_types=1);

require_once __DIR__ . '/Model.php';

class Message extends Model
{
    /** Les contacts de ce membre, le plus récent d'abord. */
    public function getConversationsList(int $userId): array
    {
        return $this->rows('
            SELECT u.id_user, u.username, u.photo, MAX(m.date_envoi) AS last_message_time
            FROM messages m
            JOIN users u ON u.id_user = IF(m.sender_id = ?, m.receiver_id, m.sender_id)
            WHERE ? IN (m.sender_id, m.receiver_id)
            GROUP BY u.id_user, u.username, u.photo
            ORDER BY last_message_time DESC', [$userId, $userId]);
    }

    public function getConversation(int $first, int $second): array
    {
        return $this->rows('
            SELECT id_message, sender_id, contenu, date_envoi
            FROM messages
            WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)
            ORDER BY date_envoi, id_message', [$first, $second, $second, $first]);
    }

    public function sendMessage(int $senderId, int $receiverId, string $content): void
    {
        $this->run('INSERT INTO messages (sender_id, receiver_id, contenu) VALUES (?, ?, ?)', [$senderId, $receiverId, $content]);
    }
}
