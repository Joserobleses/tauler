<?php
declare(strict_types=1);

namespace App;

class Organization {
    private static ?array $settings = null;

    public static function init(): void {
        if (self::$settings === null) {
            self::$settings = [];
            try {
                $db = \getDB();
                $stmt = $db->query("SELECT key_name, value FROM organization_settings");
                foreach ($stmt as $row) {
                    self::$settings[$row['key_name']] = $row['value'];
                }
            } catch (\Throwable $e) {
                // Tabla aún no existe
            }
        }
    }

    public static function get(string $key, ?string $default = null): ?string {
        self::init();
        return self::$settings[$key] ?? $default;
    }

    public static function set(string $key, string $value): void {
        $db = \getDB();
        $sql = "INSERT INTO organization_settings (key_name, value)
                VALUES (:key, :value)
                ON DUPLICATE KEY UPDATE value = :value2";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            'key' => $key,
            'value' => $value,
            'value2' => $value,
        ]);
        self::$settings[$key] = $value;
    }

    public static function getAll(): array {
        self::init();
        return self::$settings;
    }
}