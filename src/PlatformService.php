<?php
declare(strict_types=1);

namespace App;

use PDO;

class PlatformService {
    public static function getPredefinedPlatforms(): array {
        return [
            ['name' => 'InfoJobs', 'url' => 'https://www.infojobs.net', 'cat' => 'general', 'api' => 'https://developer.infojobs.net/'],
            ['name' => 'LinkedIn', 'url' => 'https://www.linkedin.com/jobs', 'cat' => 'profesional', 'api' => 'https://learn.microsoft.com/en-us/linkedin/consumer/integrations/self-serve/share-on-linkedin'],
            ['name' => 'Indeed', 'url' => 'https://es.indeed.com', 'cat' => 'general', 'api' => 'https://developer.indeed.com/'],
            ['name' => 'Tecnoempleo', 'url' => 'https://www.tecnoempleo.com', 'cat' => 'it_tecnologia', 'api' => ''],
            ['name' => 'Empléate (SEPE)', 'url' => 'https://www.empleate.gob.es', 'cat' => 'publico', 'api' => ''],
            ['name' => 'Infoempleo', 'url' => 'https://www.infoempleo.com', 'cat' => 'general', 'api' => ''],
            ['name' => 'Turijobs', 'url' => 'https://www.turijobs.com', 'cat' => 'hosteleria_turismo', 'api' => ''],
            ['name' => 'Talent.com', 'url' => 'https://es.talent.com', 'cat' => 'general', 'api' => ''],
            ['name' => 'JobToday', 'url' => 'https://jobtoday.com/es', 'cat' => 'servicios_comercio', 'api' => ''],
        ];
    }

    public static function listForUser(int $userId): array {
        $db = \getDB();
        $stmt = $db->prepare("SELECT * FROM platforms WHERE user_id = :uid ORDER BY platform_name ASC");
        $stmt->execute(['uid' => $userId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as &$r) {
            $r['decrypted_password'] = !empty($r['encrypted_password'])
                ? CryptoService::decrypt($r['encrypted_password'])
                : '';
        }
        return $rows;
    }

    public static function find(int $id, int $userId): ?array {
        $db = \getDB();
        $stmt = $db->prepare("SELECT * FROM platforms WHERE id = :id AND user_id = :uid LIMIT 1");
        $stmt->execute(['id' => $id, 'uid' => $userId]);
        $r = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($r) {
            $r['decrypted_password'] = !empty($r['encrypted_password'])
                ? CryptoService::decrypt($r['encrypted_password'])
                : '';
            return $r;
        }
        return null;
    }

    public static function save(int $userId, array $data, ?int $id = null): int {
        $db = \getDB();
        $encPassword = !empty($data['password']) ? CryptoService::encrypt((string)$data['password']) : null;

        if ($id) {
            $sql = "UPDATE platforms SET
                        platform_name = :name,
                        website_url = :url,
                        username = :user,
                        category = :cat,
                        notes = :notes,
                        api_docs_url = :api";
            if ($encPassword !== null) {
                $sql .= ", encrypted_password = :pass";
            }
            $sql .= " WHERE id = :id AND user_id = :uid";

            $stmt = $db->prepare($sql);
            $params = [
                'name' => trim((string)$data['platform_name']),
                'url' => trim((string)$data['website_url']),
                'user' => $data['username'] ?? null,
                'cat' => $data['category'] ?? 'general',
                'notes' => $data['notes'] ?? null,
                'api' => $data['api_docs_url'] ?? null,
                'id' => $id,
                'uid' => $userId,
            ];
            if ($encPassword !== null) {
                $params['pass'] = $encPassword;
            }
            $stmt->execute($params);
            return $id;
        }

        $stmt = $db->prepare("
            INSERT INTO platforms (
                user_id, platform_name, website_url, username,
                encrypted_password, category, notes, api_docs_url, is_active, created_at
            ) VALUES (
                :uid, :name, :url, :user,
                :pass, :cat, :notes, :api, 1, NOW()
            )
        ");

        $stmt->execute([
            'uid' => $userId,
            'name' => trim((string)$data['platform_name']),
            'url' => trim((string)$data['website_url']),
            'user' => $data['username'] ?? null,
            'pass' => $encPassword,
            'cat' => $data['category'] ?? 'general',
            'notes' => $data['notes'] ?? null,
            'api' => $data['api_docs_url'] ?? null,
        ]);

        return (int)$db->lastInsertId();
    }

    public static function delete(int $id, int $userId): void {
        $db = \getDB();
        $stmt = $db->prepare("DELETE FROM platforms WHERE id = :id AND user_id = :uid");
        $stmt->execute(['id' => $id, 'uid' => $userId]);
    }
}
