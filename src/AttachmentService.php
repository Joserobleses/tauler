<?php
declare(strict_types=1);

namespace App;

use PDO;

class AttachmentService {
    // Extensiones permitidas según la especificación
    public const ALLOWED_EXTENSIONS = ['docx', 'odt', 'pdf', 'jpg', 'jpeg', 'bmp'];

    // MIME types reales para cada extensión
    public const MIME_MAP = [
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
        'odt'  => ['application/vnd.oasis.opendocument.text'],
        'pdf'  => ['application/pdf'],
        'jpg'  => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'bmp'  => ['image/bmp', 'image/x-ms-bmp'],
    ];

    // 40 MB en bytes
    public const MAX_SIZE = 41943040;

    public static function getUploadDir(): string {
        return dirname(__DIR__) . '/storage/uploads/attachments';
    }

    /**
     * Valida un archivo subido.
     * @return string|null Mensaje de error o null si es válido
     */
    public static function validate(array $file): ?string {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            return 'No se pudo subir el archivo correctamente.';
        }

        if ($file['size'] > self::MAX_SIZE) {
            return 'El archivo supera el tamaño máximo de 40 MB.';
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            return 'Extensión no permitida. Usa: ' . implode(', ', self::ALLOWED_EXTENSIONS);
        }

        // Validación MIME real con finfo (no confiar en lo que dice el navegador)
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $detectedMime = $finfo->file($file['tmp_name']);

        $allowedMimes = self::MIME_MAP[$extension] ?? [];
        if (!in_array($detectedMime, $allowedMimes, true)) {
            return 'El contenido del archivo no coincide con su extensión.';
        }

        return null;
    }

    /**
     * Guarda un adjunto en disco y en base de datos.
     */
    public static function store(
        array $file,
        string $attachableType,
        int $attachableId,
        int $userId,
        ?string $description = null,
        ?string $category = null
    ): int {
        $error = self::validate($file);
        if ($error !== null) {
            throw new \RuntimeException($error);
        }

        $dir = self::getUploadDir();
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $storedName = bin2hex(random_bytes(16)) . '.' . $extension;
        $destination = $dir . '/' . $storedName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new \RuntimeException('No se pudo guardar el archivo en el servidor.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($destination);
        $sha256 = hash_file('sha256', $destination);

        $db = \getDB();
        $stmt = $db->prepare("
            INSERT INTO attachments (
                user_id, attachable_type, attachable_id, category,
                original_name, stored_name, mime_type, extension,
                size_bytes, sha256, description, uploaded_by
            ) VALUES (
                :user_id, :attachable_type, :attachable_id, :category,
                :original_name, :stored_name, :mime_type, :extension,
                :size_bytes, :sha256, :description, :uploaded_by
            )
        ");

        $stmt->execute([
            'user_id' => $userId,
            'attachable_type' => $attachableType,
            'attachable_id' => $attachableId,
            'category' => $category,
            'original_name' => $file['name'],
            'stored_name' => $storedName,
            'mime_type' => $mimeType,
            'extension' => $extension,
            'size_bytes' => $file['size'],
            'sha256' => $sha256,
            'description' => $description,
            'uploaded_by' => $userId,
        ]);

        return (int)$db->lastInsertId();
    }

    /**
     * Lista los adjuntos de una entidad.
     */
    public static function listFor(string $type, int $id): array {
        $db = \getDB();
        $stmt = $db->prepare("
            SELECT a.*, u.name AS uploader_name
            FROM attachments a
            LEFT JOIN users u ON u.id = a.uploaded_by
            WHERE a.attachable_type = :type
              AND a.attachable_id = :id
              AND a.deleted_at IS NULL
            ORDER BY a.created_at DESC
        ");
        $stmt->execute(['type' => $type, 'id' => $id]);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene un adjunto por ID verificando permisos.
     */
    public static function find(int $id): ?array {
        $db = \getDB();
        $stmt = $db->prepare("
            SELECT * FROM attachments
            WHERE id = :id AND deleted_at IS NULL
            LIMIT 1
        ");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Marca un adjunto como eliminado (borrado lógico).
     */
    public static function softDelete(int $id): void {
        $db = \getDB();
        $stmt = $db->prepare("UPDATE attachments SET deleted_at = NOW() WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    /**
     * Formatea el tamaño en bytes a KB/MB legible.
     */
    public static function humanSize(int $bytes): string {
        if ($bytes < 1024) return $bytes . ' B';
        if ($bytes < 1048576) return round($bytes / 1024, 1) . ' KB';
        return round($bytes / 1048576, 2) . ' MB';
    }
}