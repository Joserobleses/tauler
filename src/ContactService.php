<?php
declare(strict_types=1);

namespace App;

class ContactService {
    public static function get(string $type, int $id): ?array {
        $db = \getDB();
        $stmt = $db->prepare("
            SELECT * FROM contact_info
            WHERE contactable_type = :type AND contactable_id = :id
            LIMIT 1
        ");
        $stmt->execute(['type' => $type, 'id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function save(
        string $type,
        int $id,
        int $userId,
        ?string $name,
        ?string $phone,
        ?string $email,
        ?string $role
    ): void {
        $db = \getDB();
        $stmt = $db->prepare("
            INSERT INTO contact_info (user_id, contactable_type, contactable_id, contact_name, contact_phone, contact_email, contact_role)
            VALUES (:user_id, :type, :id, :name, :phone, :email, :role)
            ON DUPLICATE KEY UPDATE
                contact_name = VALUES(contact_name),
                contact_phone = VALUES(contact_phone),
                contact_email = VALUES(contact_email),
                contact_role = VALUES(contact_role)
        ");
        $stmt->execute([
            'user_id' => $userId,
            'type' => $type,
            'id' => $id,
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'role' => $role,
        ]);
    }
}