<?php
declare(strict_types=1);

namespace App;

use PDO;

class TaskNoteService {
    // ==========================================
    // NOTAS DE MENTORÍA (PRIVADAS / COMPARTIDAS)
    // ==========================================
    public static function getNotesForCandidate(int $candidatoId, bool $canSeePrivate = false): array {
        $db = \getDB();
        $sql = "
            SELECT n.*, o.name AS orientador_name
            FROM counselor_notes n
            JOIN users o ON n.orientador_id = o.id
            WHERE n.candidato_id = :cid
        ";
        if (!$canSeePrivate) {
            $sql .= " AND n.is_private = 0";
        }
        $sql .= " ORDER BY n.created_at DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute(['cid' => $candidatoId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function saveNote(
        int $orientadorId,
        int $candidatoId,
        string $title,
        string $content,
        bool $isPrivate = true,
        ?int $noteId = null
    ): int {
        $db = \getDB();
        if ($noteId) {
            $stmt = $db->prepare("
                UPDATE counselor_notes SET
                    title = :title, content = :content, is_private = :priv
                WHERE id = :id AND orientador_id = :oid
            ");
            $stmt->execute([
                'title' => trim($title),
                'content' => trim($content),
                'priv' => $isPrivate ? 1 : 0,
                'id' => $noteId,
                'oid' => $orientadorId,
            ]);
            return $noteId;
        }

        $stmt = $db->prepare("
            INSERT INTO counselor_notes (orientador_id, candidato_id, is_private, title, content, created_at)
            VALUES (:oid, :cid, :priv, :title, :content, NOW())
        ");
        $stmt->execute([
            'oid' => $orientadorId,
            'cid' => $candidatoId,
            'priv' => $isPrivate ? 1 : 0,
            'title' => trim($title),
            'content' => trim($content),
        ]);

        $id = (int)$db->lastInsertId();

        if (!$isPrivate) {
            NotificationService::create(
                $candidatoId,
                $orientadorId,
                'Nueva nota de orientación compartida',
                "Tu orientador ha compartido un resumen/feedback de la sesión: {$title}",
                'counselor_note',
                'counselor_note',
                $id
            );
        }

        return $id;
    }

    public static function deleteNote(int $noteId, int $orientadorId): void {
        $db = \getDB();
        $stmt = $db->prepare("DELETE FROM counselor_notes WHERE id = :id AND orientador_id = :oid");
        $stmt->execute(['id' => $noteId, 'oid' => $orientadorId]);
    }

    // ==========================================
    // METAS Y TAREAS SEMANALES (CHALLENGES)
    // ==========================================
    public static function getTasksForCandidate(int $candidatoId): array {
        $db = \getDB();
        $stmt = $db->prepare("
            SELECT t.*, o.name AS orientador_name
            FROM counselor_tasks t
            JOIN users o ON t.orientador_id = o.id
            WHERE t.candidato_id = :cid
            ORDER BY t.status ASC, t.due_date ASC, t.created_at DESC
        ");
        $stmt->execute(['cid' => $candidatoId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function saveTask(
        int $orientadorId,
        int $candidatoId,
        string $title,
        ?string $description = null,
        ?string $dueDate = null,
        ?int $taskId = null
    ): int {
        $db = \getDB();
        if ($taskId) {
            $stmt = $db->prepare("
                UPDATE counselor_tasks SET
                    title = :title, description = :desc, due_date = :due
                WHERE id = :id AND orientador_id = :oid
            ");
            $stmt->execute([
                'title' => trim($title),
                'desc' => $description,
                'due' => $dueDate ?: null,
                'id' => $taskId,
                'oid' => $orientadorId,
            ]);
            return $taskId;
        }

        $stmt = $db->prepare("
            INSERT INTO counselor_tasks (orientador_id, candidato_id, title, description, due_date, status, created_at)
            VALUES (:oid, :cid, :title, :desc, :due, 'pending', NOW())
        ");
        $stmt->execute([
            'oid' => $orientadorId,
            'cid' => $candidatoId,
            'title' => trim($title),
            'desc' => $description,
            'due' => $dueDate ?: null,
        ]);

        $id = (int)$db->lastInsertId();

        NotificationService::create(
            $candidatoId,
            $orientadorId,
            'Nueva tarea/reto asignado por tu orientador',
            "Se te ha asignado una nueva meta semanal: {$title}",
            'task_assigned',
            'counselor_task',
            $id
        );

        return $id;
    }

    public static function updateTaskStatus(int $taskId, int $userId, string $status, ?string $feedback = null): void {
        $db = \getDB();
        $completedAt = ($status === 'completed') ? date('Y-m-d H:i:s') : null;

        $stmt = $db->prepare("
            UPDATE counselor_tasks SET
                status = :status,
                counselor_feedback = COALESCE(:fb, counselor_feedback),
                completed_at = CASE WHEN :status2 = 'completed' THEN NOW() ELSE completed_at END
            WHERE id = :id AND (candidato_id = :uid1 OR orientador_id = :uid2)
        ");
        $stmt->execute([
            'status' => $status,
            'status2' => $status,
            'fb' => $feedback,
            'id' => $taskId,
            'uid1' => $userId,
            'uid2' => $userId,
        ]);

        // Si el candidato marca como completada, notificar al orientador
        $stmt = $db->prepare("SELECT orientador_id, candidato_id, title FROM counselor_tasks WHERE id = :id");
        $stmt->execute(['id' => $taskId]);
        $task = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($task && $userId === (int)$task['candidato_id']) {
            NotificationService::create(
                (int)$task['orientador_id'],
                $userId,
                'Candidato completó tarea asignada',
                "El candidato ha marcado como completada la tarea: {$task['title']}",
                'task_completed',
                'counselor_task',
                $taskId
            );
        }
    }

    public static function deleteTask(int $taskId, int $orientadorId): void {
        $db = \getDB();
        $stmt = $db->prepare("DELETE FROM counselor_tasks WHERE id = :id AND orientador_id = :oid");
        $stmt->execute(['id' => $taskId, 'oid' => $orientadorId]);
    }
}
