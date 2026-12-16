<?php
declare(strict_types=1);

namespace App;

use PDO;

class NotificationService {
    public static function create(
        int $userId,
        ?int $senderId,
        string $title,
        string $message,
        string $actionType = 'info',
        ?string $entityType = null,
        ?int $entityId = null,
        ?array $payload = null
    ): int {
        $db = \getDB();
        $stmt = $db->prepare("
            INSERT INTO notifications (
                user_id, sender_id, title, message, action_type,
                entity_type, entity_id, is_read, data_payload, created_at
            ) VALUES (
                :user_id, :sender_id, :title, :message, :action_type,
                :entity_type, :entity_id, 0, :data_payload, NOW()
            )
        ");

        $stmt->execute([
            'user_id' => $userId,
            'sender_id' => $senderId,
            'title' => $title,
            'message' => $message,
            'action_type' => $actionType,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'data_payload' => $payload !== null ? json_encode($payload, JSON_UNESCAPED_UNICODE) : null,
        ]);

        return (int)$db->lastInsertId();
    }

    /**
     * Notifica a todos los orientadores asignados (o a todos los admins si no hay asignación específica)
     * cada vez que un candidato realiza una acción relevante.
     */
    public static function notifyAdminsForCandidateAction(
        int $candidateUserId,
        string $title,
        string $message,
        string $actionType,
        ?string $entityType = null,
        ?int $entityId = null,
        ?array $payload = null
    ): void {
        $db = \getDB();

        // Obtener orientadores asignados al candidato
        $stmt = $db->prepare("
            SELECT DISTINCT orientador_id 
            FROM user_assignments 
            WHERE candidato_id = :cid
        ");
        $stmt->execute(['cid' => $candidateUserId]);
        $orientadorIds = $stmt->fetchAll(PDO::FETCH_COLUMN);

        // Si no tiene asignados, notificar a todos los administradores/orientadores
        if (empty($orientadorIds)) {
            $stmt = $db->query("
                SELECT u.id 
                FROM users u 
                JOIN roles r ON u.role_id = r.id 
                WHERE r.name IN ('admin', 'superadmin', 'orientador') 
                  AND u.is_active = 1
            ");
            $orientadorIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
        }

        foreach ($orientadorIds as $oid) {
            self::create(
                (int)$oid,
                $candidateUserId,
                $title,
                $message,
                $actionType,
                $entityType,
                $entityId,
                $payload
            );
        }
    }

    /**
     * Envía una notificación a todos los integrantes de un grupo.
     */
    public static function notifyGroup(
        int $groupId,
        ?int $senderId,
        string $title,
        string $message,
        string $actionType = 'group',
        ?array $payload = null
    ): int {
        $db = \getDB();
        $stmt = $db->prepare("SELECT user_id FROM notification_group_members WHERE group_id = :gid");
        $stmt->execute(['gid' => $groupId]);
        $members = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $count = 0;
        foreach ($members as $uid) {
            self::create((int)$uid, $senderId, $title, $message, $actionType, 'group', $groupId, $payload);
            $count++;
        }
        return $count;
    }

    public static function getUserNotifications(int $userId, bool $unreadOnly = false, int $limit = 50): array {
        $db = \getDB();
        $sql = "
            SELECT n.*, u.name AS sender_name 
            FROM notifications n
            LEFT JOIN users u ON n.sender_id = u.id
            WHERE n.user_id = :uid
        ";
        if ($unreadOnly) {
            $sql .= " AND n.is_read = 0";
        }
        $sql .= " ORDER BY n.created_at DESC LIMIT " . (int)$limit;

        $stmt = $db->prepare($sql);
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getUnreadCount(int $userId): int {
        $db = \getDB();
        $stmt = $db->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = :uid AND is_read = 0");
        $stmt->execute(['uid' => $userId]);
        return (int)$stmt->fetchColumn();
    }

    public static function markAsRead(int $notificationId, int $userId): void {
        $db = \getDB();
        $stmt = $db->prepare("UPDATE notifications SET is_read = 1 WHERE id = :id AND user_id = :uid");
        $stmt->execute(['id' => $notificationId, 'uid' => $userId]);
    }

    public static function markAllAsRead(int $userId): void {
        $db = \getDB();
        $stmt = $db->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = :uid");
        $stmt->execute(['uid' => $userId]);
    }

    /**
     * Registro de actividad para orientadores: permite filtrar todas las acciones realizadas por los candidatos.
     */
    public static function getAdminFilteredActivity(
        ?int $candidateId = null,
        ?string $actionType = null,
        ?string $fromDate = null,
        ?string $toDate = null,
        int $limit = 100
    ): array {
        $db = \getDB();
        $sql = "
            SELECT n.*, sender.name AS candidate_name, sender.email AS candidate_email
            FROM notifications n
            JOIN users sender ON n.sender_id = sender.id
            WHERE n.sender_id IS NOT NULL
        ";
        $params = [];

        if ($candidateId !== null && $candidateId > 0) {
            $sql .= " AND n.sender_id = :candidate_id";
            $params['candidate_id'] = $candidateId;
        }
        if ($actionType !== null && $actionType !== '') {
            $sql .= " AND n.action_type = :action_type";
            $params['action_type'] = $actionType;
        }
        if ($fromDate !== null && $fromDate !== '') {
            $sql .= " AND DATE(n.created_at) >= :from_date";
            $params['from_date'] = $fromDate;
        }
        if ($toDate !== null && $toDate !== '') {
            $sql .= " AND DATE(n.created_at) <= :to_date";
            $params['to_date'] = $toDate;
        }

        $sql .= " ORDER BY n.created_at DESC LIMIT " . (int)$limit;

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
