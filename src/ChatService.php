<?php
declare(strict_types=1);

namespace App;

use PDO;

class ChatService {
    public static function getOrCreateConversation(int $user1Id, int $user2Id): int {
        $db = \getDB();
        $min = min($user1Id, $user2Id);
        $max = max($user1Id, $user2Id);

        $stmt = $db->prepare("SELECT id FROM chat_conversations WHERE user1_id = :u1 AND user2_id = :u2");
        $stmt->execute(['u1' => $min, 'u2' => $max]);
        $id = $stmt->fetchColumn();

        if ($id) {
            return (int)$id;
        }

        $stmt = $db->prepare("INSERT INTO chat_conversations (user1_id, user2_id, created_at) VALUES (:u1, :u2, NOW())");
        $stmt->execute(['u1' => $min, 'u2' => $max]);
        return (int)$db->lastInsertId();
    }

    public static function getConversations(int $userId): array {
        $db = \getDB();
        $stmt = $db->prepare("
            SELECT c.*,
                   CASE WHEN c.user1_id = ? THEN u2.id ELSE u1.id END AS other_user_id,
                   CASE WHEN c.user1_id = ? THEN u2.name ELSE u1.name END AS other_user_name,
                   CASE WHEN c.user1_id = ? THEN u2.email ELSE u1.email END AS other_user_email,
                   CASE WHEN c.user1_id = ? THEN r2.name ELSE r1.name END AS other_user_role,
                   (SELECT COUNT(*) FROM chat_messages m WHERE m.conversation_id = c.id AND m.sender_id != ? AND m.is_read = 0) AS unread_count,
                   (SELECT message FROM chat_messages m WHERE m.conversation_id = c.id ORDER BY m.created_at DESC LIMIT 1) AS last_message_text,
                   (SELECT created_at FROM chat_messages m WHERE m.conversation_id = c.id ORDER BY m.created_at DESC LIMIT 1) AS last_message_time
            FROM chat_conversations c
            JOIN users u1 ON c.user1_id = u1.id
            JOIN roles r1 ON u1.role_id = r1.id
            JOIN users u2 ON c.user2_id = u2.id
            JOIN roles r2 ON u2.role_id = r2.id
            WHERE c.user1_id = ? OR c.user2_id = ?
            ORDER BY c.last_message_at DESC, c.id DESC
        ");
        $stmt->execute([$userId, $userId, $userId, $userId, $userId, $userId, $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getMessages(int $conversationId, int $limit = 100): array {
        $db = \getDB();
        $stmt = $db->prepare("
            SELECT m.*, u.name AS sender_name, a.original_name AS attachment_name, a.stored_name AS attachment_stored
            FROM chat_messages m
            JOIN users u ON m.sender_id = u.id
            LEFT JOIN attachments a ON m.attachment_id = a.id
            WHERE m.conversation_id = :cid
            ORDER BY m.created_at ASC
            LIMIT " . (int)$limit . "
        ");
        $stmt->execute(['cid' => $conversationId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function sendMessage(int $conversationId, int $senderId, string $message, ?int $attachmentId = null): int {
        $db = \getDB();
        $stmt = $db->prepare("
            INSERT INTO chat_messages (conversation_id, sender_id, message, attachment_id, is_read, created_at)
            VALUES (:cid, :sid, :msg, :att, 0, NOW())
        ");
        $stmt->execute([
            'cid' => $conversationId,
            'sid' => $senderId,
            'msg' => $message,
            'att' => $attachmentId
        ]);
        $msgId = (int)$db->lastInsertId();

        $stmt = $db->prepare("UPDATE chat_conversations SET last_message_at = NOW() WHERE id = :cid");
        $stmt->execute(['cid' => $conversationId]);

        // Determinar el otro usuario para notificarle
        $stmt = $db->prepare("SELECT user1_id, user2_id FROM chat_conversations WHERE id = :cid");
        $stmt->execute(['cid' => $conversationId]);
        $conv = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($conv) {
            $recipientId = ($conv['user1_id'] === $senderId) ? $conv['user2_id'] : $conv['user1_id'];
            NotificationService::create(
                $recipientId,
                $senderId,
                'Nuevo mensaje de chat',
                mb_substr($message, 0, 80) . (mb_strlen($message) > 80 ? '...' : ''),
                'chat_message',
                'chat',
                $conversationId
            );
        }

        return $msgId;
    }

    public static function getUnreadCount(int $userId): int {
        $db = \getDB();
        $stmt = $db->prepare("
            SELECT COUNT(*) 
            FROM chat_messages m
            JOIN chat_conversations c ON m.conversation_id = c.id
            WHERE (c.user1_id = ? OR c.user2_id = ?)
              AND m.sender_id != ?
              AND m.is_read = 0
        ");
        
        $stmt->execute([$userId, $userId, $userId]);
        return (int)$stmt->fetchColumn();
    }

    public static function markConversationRead(int $conversationId, int $userId): void {
        $db = \getDB();
        $stmt = $db->prepare("
            UPDATE chat_messages 
            SET is_read = 1 
            WHERE conversation_id = :cid AND sender_id != :uid
        ");
        $stmt->execute(['cid' => $conversationId, 'uid' => $userId]);
    }
}
