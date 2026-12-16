<?php
declare(strict_types=1);

namespace App;

class ProcessService {
    public static function listFor(string $type, int $id): array {
        $db = \getDB();
        $stmt = $db->prepare("
            SELECT ps.*, u.name AS author_name
            FROM process_steps ps
            LEFT JOIN users u ON u.id = ps.created_by
            WHERE ps.stepable_type = :type
              AND ps.stepable_id = :id
            ORDER BY ps.step_date DESC, ps.id DESC
        ");
        $stmt->execute(['type' => $type, 'id' => $id]);
        return $stmt->fetchAll();
    }

    public static function create(
        string $type,
        int $id,
        int $userId,
        string $stepDate,
        string $description
    ): int {
        $db = \getDB();
        $stmt = $db->prepare("
            INSERT INTO process_steps (user_id, stepable_type, stepable_id, step_date, description, created_by)
            VALUES (:user_id, :type, :id, :step_date, :description, :created_by)
        ");
        $stmt->execute([
            'user_id' => $userId,
            'type' => $type,
            'id' => $id,
            'step_date' => $stepDate,
            'description' => $description,
            'created_by' => $userId,
        ]);
        return (int)$db->lastInsertId();
    }

    public static function delete(int $id): void {
        $db = \getDB();
        $db->prepare("DELETE FROM process_steps WHERE id = :id")->execute(['id' => $id]);
    }
}