<?php
declare(strict_types=1);

namespace App;

use PDO;

class ExportService {
    public static function exportCSV(string $type, ?int $userId = null): string {
        $db = \getDB();
        $output = fopen('php://temp', 'r+');

        // UTF-8 BOM para apertura perfecta en Excel
        fwrite($output, "\xEF\xBB\xBF");

        if ($type === 'jobs') {
            fputcsv($output, ['ID', 'Puesto', 'Empresa', 'Portal Visto', 'Ref Visto', 'Portal Aplicado', 'Ref Aplicado', 'Ubicación', 'Fecha Aplicación', 'Rango Salarial', 'URL Oferta', 'Estado', 'Notas', 'Archivado', 'Creado']);
            $sql = "SELECT id, position, company, portal_seen, reference_seen, portal_applied, reference_applied, location, application_date, salary_range, offer_url, status, notes, is_archived, created_at FROM job_applications";
            if ($userId !== null) {
                $sql .= " WHERE user_id = " . (int)$userId;
            }
            $stmt = $db->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
                fputcsv($output, $row);
            }
        } elseif ($type === 'trainings') {
            fputcsv($output, ['ID', 'Curso', 'Organismo', 'Modalidad', 'Referencia', 'Ubicación', 'Horario', 'Fecha Inicio', 'Fecha Fin', 'Estado', 'Notas', 'Archivado', 'Creado']);
            $sql = "SELECT id, course_name, organism, modality, reference, location, schedule, start_date, end_date, status, notes, is_archived, created_at FROM trainings";
            if ($userId !== null) {
                $sql .= " WHERE user_id = " . (int)$userId;
            }
            $stmt = $db->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
                fputcsv($output, $row);
            }
        } elseif ($type === 'self_apps') {
            fputcsv($output, ['ID', 'Empresa', 'Área / Puesto', 'Vía de Contacto', 'Referencia', 'Ubicación', 'Fecha Envío', 'Estado', 'Notas', 'Archivado', 'Creado']);
            $sql = "SELECT id, company, position_area, submission_method, reference, location, submission_date, status, notes, is_archived, created_at FROM self_applications";
            if ($userId !== null) {
                $sql .= " WHERE user_id = " . (int)$userId;
            }
            $stmt = $db->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
                fputcsv($output, $row);
            }
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);
        return $csv;
    }

    public static function exportJSON(?int $userId = null): array {
        $db = \getDB();
        $data = [
            'app' => 'Tauler de Selecció Professional',
            'version' => '2.5',
            'exported_at' => date('c'),
            'user_id' => $userId,
            'tables' => []
        ];

        $tables = ['job_applications', 'trainings', 'self_applications', 'appointments', 'cv_profiles', 'cv_experiences', 'cv_educations', 'cv_skills', 'cv_languages', 'platforms', 'video_cvs'];

        foreach ($tables as $table) {
            $sql = "SELECT * FROM {$table}";
            if ($userId !== null) {
                $sql .= " WHERE user_id = " . (int)$userId;
            }
            $stmt = $db->query($sql);
            $data['tables'][$table] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        return $data;
    }

    public static function importJSON(array $payload, int $userId): array {
        if (empty($payload['tables']) || !is_array($payload['tables'])) {
            throw new \InvalidArgumentException('Estructura JSON no válida para importación.');
        }

        $db = \getDB();
        $importedCount = 0;
        $tables = $payload['tables'];

        $db->beginTransaction();
        try {
            // Importar Ofertas
            if (!empty($tables['job_applications'])) {
                $stmt = $db->prepare("
                    INSERT INTO job_applications (user_id, position, company, portal_seen, reference_seen, portal_applied, reference_applied, location, application_date, status, notes, offer_url, salary_range, requirements, is_archived, created_at)
                    VALUES (:uid, :pos, :comp, :pse, :rse, :pap, :rap, :loc, :adate, :stat, :notes, :url, :sal, :req, :arch, NOW())
                ");
                foreach ($tables['job_applications'] as $r) {
                    $stmt->execute([
                        'uid' => $userId,
                        'pos' => $r['position'] ?? 'Sin título',
                        'comp' => $r['company'] ?? 'Empresa',
                        'pse' => $r['portal_seen'] ?? null,
                        'rse' => $r['reference_seen'] ?? null,
                        'pap' => $r['portal_applied'] ?? null,
                        'rap' => $r['reference_applied'] ?? null,
                        'loc' => $r['location'] ?? null,
                        'adate' => $r['application_date'] ?? date('Y-m-d'),
                        'stat' => $r['status'] ?? 'inscrito',
                        'notes' => $r['notes'] ?? null,
                        'url' => $r['offer_url'] ?? null,
                        'sal' => $r['salary_range'] ?? null,
                        'req' => $r['requirements'] ?? null,
                        'arch' => !empty($r['is_archived']) ? 1 : 0,
                    ]);
                    $importedCount++;
                }
            }

            // Importar Formaciones
            if (!empty($tables['trainings'])) {
                $stmt = $db->prepare("
                    INSERT INTO trainings (user_id, course_name, organism, modality, reference, location, schedule, start_date, end_date, status, notes, is_archived, created_at)
                    VALUES (:uid, :cname, :org, :mod, :ref, :loc, :sch, :sdate, :edate, :stat, :notes, :arch, NOW())
                ");
                foreach ($tables['trainings'] as $r) {
                    $stmt->execute([
                        'uid' => $userId,
                        'cname' => $r['course_name'] ?? 'Curso',
                        'org' => $r['organism'] ?? 'Organismo',
                        'mod' => $r['modality'] ?? 'online',
                        'ref' => $r['reference'] ?? null,
                        'loc' => $r['location'] ?? null,
                        'sch' => $r['schedule'] ?? null,
                        'sdate' => $r['start_date'] ?: null,
                        'edate' => $r['end_date'] ?: null,
                        'stat' => $r['status'] ?? 'preinscrito',
                        'notes' => $r['notes'] ?? null,
                        'arch' => !empty($r['is_archived']) ? 1 : 0,
                    ]);
                    $importedCount++;
                }
            }

            // Importar Autocandidaturas
            if (!empty($tables['self_applications'])) {
                $stmt = $db->prepare("
                    INSERT INTO self_applications (user_id, company, position_area, submission_method, reference, location, submission_date, status, notes, is_archived, created_at)
                    VALUES (:uid, :comp, :pos, :method, :ref, :loc, :sdate, :stat, :notes, :arch, NOW())
                ");
                foreach ($tables['self_applications'] as $r) {
                    $stmt->execute([
                        'uid' => $userId,
                        'comp' => $r['company'] ?? 'Empresa',
                        'pos' => $r['position_area'] ?? 'Área',
                        'method' => $r['submission_method'] ?? 'email',
                        'ref' => $r['reference'] ?? null,
                        'loc' => $r['location'] ?? null,
                        'sdate' => $r['submission_date'] ?: null,
                        'stat' => $r['status'] ?? 'enviada',
                        'notes' => $r['notes'] ?? null,
                        'arch' => !empty($r['is_archived']) ? 1 : 0,
                    ]);
                    $importedCount++;
                }
            }

            $db->commit();
            return ['success' => true, 'count' => $importedCount];
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public static function createBackup(): string {
        $backupDir = dirname(__DIR__) . '/storage/backups';
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        $filename = 'backup_' . date('Y-m-d_His') . '.json';
        $fullPath = $backupDir . '/' . $filename;

        $data = self::exportJSON(null);
        file_put_contents($fullPath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return $filename;
    }

    public static function listBackups(): array {
        $backupDir = dirname(__DIR__) . '/storage/backups';
        if (!is_dir($backupDir)) {
            return [];
        }

        $files = glob($backupDir . '/*.json');
        $backups = [];
        foreach ($files as $f) {
            $backups[] = [
                'filename' => basename($f),
                'size' => filesize($f),
                'date' => date('Y-m-d H:i:s', filemtime($f))
            ];
        }

        usort($backups, fn($a, $b) => strcmp($b['filename'], $a['filename']));
        return $backups;
    }
}
