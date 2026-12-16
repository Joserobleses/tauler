<?php
declare(strict_types=1);

namespace App;

use PDO;

class SponsorService {
    public static function listActive(): array {
        $db = \getDB();
        $stmt = $db->query("SELECT * FROM sponsors WHERE is_active = 1 ORDER BY sort_order ASC, name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function listAll(): array {
        $db = \getDB();
        $stmt = $db->query("SELECT * FROM sponsors ORDER BY sort_order ASC, name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find(int $id): ?array {
        $db = \getDB();
        $stmt = $db->prepare("SELECT * FROM sponsors WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public static function save(array $data, ?int $id = null): int {
        $db = \getDB();
        if ($id) {
            $stmt = $db->prepare("
                UPDATE sponsors SET
                    name = :name,
                    logo_url = :logo,
                    website_url = :url,
                    description = :desc,
                    sort_order = :sort,
                    is_active = :active
                WHERE id = :id
            ");
            $stmt->execute([
                'name' => trim($data['name']),
                'logo' => $data['logo_url'] ?? null,
                'url' => $data['website_url'] ?? null,
                'desc' => $data['description'] ?? null,
                'sort' => (int)($data['sort_order'] ?? 0),
                'active' => !empty($data['is_active']) ? 1 : 0,
                'id' => $id,
            ]);
            return $id;
        }

        $stmt = $db->prepare("
            INSERT INTO sponsors (name, logo_url, website_url, description, sort_order, is_active, created_at)
            VALUES (:name, :logo, :url, :desc, :sort, :active, NOW())
        ");
        $stmt->execute([
            'name' => trim($data['name']),
            'logo' => $data['logo_url'] ?? null,
            'url' => $data['website_url'] ?? null,
            'desc' => $data['description'] ?? null,
            'sort' => (int)($data['sort_order'] ?? 0),
            'active' => !empty($data['is_active']) ? 1 : 0,
        ]);
        return (int)$db->lastInsertId();
    }

    public static function delete(int $id): void {
        $db = \getDB();
        $stmt = $db->prepare("DELETE FROM sponsors WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}
