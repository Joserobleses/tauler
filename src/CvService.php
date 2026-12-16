<?php
declare(strict_types=1);

namespace App;

use PDO;

class CvService {
    public static function getProfile(int $userId): ?array {
        $db = \getDB();
        $stmt = $db->prepare("
            SELECT p.*, u.name, u.email, u.phone 
            FROM users u
            LEFT JOIN cv_profiles p ON u.id = p.user_id
            WHERE u.id = :uid
            LIMIT 1
        ");
        $stmt->execute(['uid' => $userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public static function saveProfile(int $userId, array $data): void {
        $db = \getDB();
        $stmt = $db->prepare("
            INSERT INTO cv_profiles (
                user_id, headline, summary, location, website_url,
                linkedin_url, github_url, driving_license, availability,
                gdpr_ai_consent, gdpr_ai_consent_at
            ) VALUES (
                :uid, :headline, :summary, :location, :website,
                :linkedin, :github, :license, :availability,
                :consent, CASE WHEN :consent2 = 1 THEN NOW() ELSE NULL END
            )
            ON DUPLICATE KEY UPDATE
                headline = VALUES(headline),
                summary = VALUES(summary),
                location = VALUES(location),
                website_url = VALUES(website_url),
                linkedin_url = VALUES(linkedin_url),
                github_url = VALUES(github_url),
                driving_license = VALUES(driving_license),
                availability = VALUES(availability),
                gdpr_ai_consent = VALUES(gdpr_ai_consent),
                gdpr_ai_consent_at = VALUES(gdpr_ai_consent_at)
        ");

        $consent = !empty($data['gdpr_ai_consent']) ? 1 : 0;

        $stmt->execute([
            'uid' => $userId,
            'headline' => $data['headline'] ?? '',
            'summary' => $data['summary'] ?? '',
            'location' => $data['location'] ?? '',
            'website' => $data['website_url'] ?? '',
            'linkedin' => $data['linkedin_url'] ?? '',
            'github' => $data['github_url'] ?? '',
            'license' => $data['driving_license'] ?? '',
            'availability' => $data['availability'] ?? '',
            'consent' => $consent,
            'consent2' => $consent,
        ]);

        // Actualizar datos de usuario básicos si se envían
        if (!empty($data['name']) || !empty($data['phone'])) {
            $stmt = $db->prepare("UPDATE users SET name = COALESCE(:name, name), phone = :phone WHERE id = :uid");
            $stmt->execute([
                'name' => !empty($data['name']) ? $data['name'] : null,
                'phone' => $data['phone'] ?? null,
                'uid' => $userId
            ]);
        }

        NotificationService::notifyAdminsForCandidateAction(
            $userId,
            'Perfil y CV Digital actualizado',
            'El candidato ha actualizado los datos de su currículum digital.',
            'cv_update',
            'cv_profile',
            $userId
        );
    }

    public static function getExperiences(int $userId): array {
        $db = \getDB();
        $stmt = $db->prepare("SELECT * FROM cv_experiences WHERE user_id = :uid ORDER BY is_current DESC, start_date DESC");
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function saveExperience(int $userId, array $data, ?int $id = null): int {
        $db = \getDB();
        if ($id) {
            $stmt = $db->prepare("
                UPDATE cv_experiences SET
                    position = :pos, company = :comp, location = :loc,
                    start_date = :sdate, end_date = :edate, is_current = :curr,
                    description = :desc
                WHERE id = :id AND user_id = :uid
            ");
            $stmt->execute([
                'pos' => $data['position'],
                'comp' => $data['company'],
                'loc' => $data['location'] ?? null,
                'sdate' => $data['start_date'] ?: null,
                'edate' => !empty($data['is_current']) ? null : ($data['end_date'] ?: null),
                'curr' => !empty($data['is_current']) ? 1 : 0,
                'desc' => $data['description'] ?? null,
                'id' => $id,
                'uid' => $userId,
            ]);
            return $id;
        }

        $stmt = $db->prepare("
            INSERT INTO cv_experiences (user_id, position, company, location, start_date, end_date, is_current, description)
            VALUES (:uid, :pos, :comp, :loc, :sdate, :edate, :curr, :desc)
        ");
        $stmt->execute([
            'uid' => $userId,
            'pos' => $data['position'],
            'comp' => $data['company'],
            'loc' => $data['location'] ?? null,
            'sdate' => $data['start_date'] ?: null,
            'edate' => !empty($data['is_current']) ? null : ($data['end_date'] ?: null),
            'curr' => !empty($data['is_current']) ? 1 : 0,
            'desc' => $data['description'] ?? null,
        ]);
        return (int)$db->lastInsertId();
    }

    public static function deleteExperience(int $id, int $userId): void {
        $db = \getDB();
        $stmt = $db->prepare("DELETE FROM cv_experiences WHERE id = :id AND user_id = :uid");
        $stmt->execute(['id' => $id, 'uid' => $userId]);
    }

    public static function getEducations(int $userId): array {
        $db = \getDB();
        $stmt = $db->prepare("SELECT * FROM cv_educations WHERE user_id = :uid ORDER BY is_current DESC, start_date DESC");
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function saveEducation(int $userId, array $data, ?int $id = null): int {
        $db = \getDB();
        if ($id) {
            $stmt = $db->prepare("
                UPDATE cv_educations SET
                    institution = :inst, degree = :deg, field_of_study = :field,
                    start_date = :sdate, end_date = :edate, is_current = :curr,
                    description = :desc
                WHERE id = :id AND user_id = :uid
            ");
            $stmt->execute([
                'inst' => $data['institution'],
                'deg' => $data['degree'],
                'field' => $data['field_of_study'] ?? null,
                'sdate' => $data['start_date'] ?: null,
                'edate' => !empty($data['is_current']) ? null : ($data['end_date'] ?: null),
                'curr' => !empty($data['is_current']) ? 1 : 0,
                'desc' => $data['description'] ?? null,
                'id' => $id,
                'uid' => $userId,
            ]);
            return $id;
        }

        $stmt = $db->prepare("
            INSERT INTO cv_educations (user_id, institution, degree, field_of_study, start_date, end_date, is_current, description)
            VALUES (:uid, :inst, :deg, :field, :sdate, :edate, :curr, :desc)
        ");
        $stmt->execute([
            'uid' => $userId,
            'inst' => $data['institution'],
            'deg' => $data['degree'],
            'field' => $data['field_of_study'] ?? null,
            'sdate' => $data['start_date'] ?: null,
            'edate' => !empty($data['is_current']) ? null : ($data['end_date'] ?: null),
            'curr' => !empty($data['is_current']) ? 1 : 0,
            'desc' => $data['description'] ?? null,
        ]);
        return (int)$db->lastInsertId();
    }

    public static function deleteEducation(int $id, int $userId): void {
        $db = \getDB();
        $stmt = $db->prepare("DELETE FROM cv_educations WHERE id = :id AND user_id = :uid");
        $stmt->execute(['id' => $id, 'uid' => $userId]);
    }

    public static function getSkills(int $userId): array {
        $db = \getDB();
        $stmt = $db->prepare("SELECT * FROM cv_skills WHERE user_id = :uid ORDER BY category ASC, sort_order ASC");
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function saveSkill(int $userId, string $name, string $level = 'intermedio', string $category = 'tecnica'): int {
        $db = \getDB();
        $stmt = $db->prepare("INSERT INTO cv_skills (user_id, skill_name, level, category) VALUES (:uid, :name, :level, :cat)");
        $stmt->execute(['uid' => $userId, 'name' => trim($name), 'level' => $level, 'cat' => $category]);
        return (int)$db->lastInsertId();
    }

    public static function deleteSkill(int $id, int $userId): void {
        $db = \getDB();
        $stmt = $db->prepare("DELETE FROM cv_skills WHERE id = :id AND user_id = :uid");
        $stmt->execute(['id' => $id, 'uid' => $userId]);
    }

    public static function getLanguages(int $userId): array {
        $db = \getDB();
        $stmt = $db->prepare("SELECT * FROM cv_languages WHERE user_id = :uid ORDER BY sort_order ASC");
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function saveLanguage(int $userId, string $name, string $proficiency = 'B2'): int {
        $db = \getDB();
        $stmt = $db->prepare("INSERT INTO cv_languages (user_id, language_name, proficiency) VALUES (:uid, :name, :prof)");
        $stmt->execute(['uid' => $userId, 'name' => trim($name), 'prof' => $proficiency]);
        return (int)$db->lastInsertId();
    }

    public static function deleteLanguage(int $id, int $userId): void {
        $db = \getDB();
        $stmt = $db->prepare("DELETE FROM cv_languages WHERE id = :id AND user_id = :uid");
        $stmt->execute(['id' => $id, 'uid' => $userId]);
    }

    public static function getFullCV(int $userId): array {
        return [
            'profile' => self::getProfile($userId),
            'experiences' => self::getExperiences($userId),
            'educations' => self::getEducations($userId),
            'skills' => self::getSkills($userId),
            'languages' => self::getLanguages($userId),
        ];
    }

    /**
     * Extrae todo el texto plano estructurado del CV digital para el análisis del copiloto de IA.
     */
    public static function extractTextFromCV(int $userId): string {
        $cv = self::getFullCV($userId);
        $p = $cv['profile'] ?? [];
        $text = "DATOS PROFESIONALES:\n";
        $text .= "Nombre: " . ($p['name'] ?? '') . "\n";
        $text .= "Email: " . ($p['email'] ?? '') . " | Tel: " . ($p['phone'] ?? '') . " | Ubicación: " . ($p['location'] ?? '') . "\n";
        $text .= "Titular: " . ($p['headline'] ?? '') . "\n";
        $text .= "Resumen: " . ($p['summary'] ?? '') . "\n\n";

        $text .= "EXPERIENCIA LABORAL:\n";
        foreach ($cv['experiences'] as $exp) {
            $text .= "- " . $exp['position'] . " en " . $exp['company'] . " (" . ($exp['location'] ?? '') . ") | ";
            $text .= ($exp['start_date'] ?? '') . " a " . ($exp['is_current'] ? 'Actual' : ($exp['end_date'] ?? '')) . "\n";
            $text .= "  Descripción: " . ($exp['description'] ?? '') . "\n";
        }
        $text .= "\nFORMACIÓN ACADÉMICA:\n";
        foreach ($cv['educations'] as $edu) {
            $text .= "- " . $edu['degree'] . " en " . ($edu['field_of_study'] ?? '') . " (" . $edu['institution'] . ") | ";
            $text .= ($edu['start_date'] ?? '') . " a " . ($edu['is_current'] ? 'En curso' : ($edu['end_date'] ?? '')) . "\n";
            $text .= "  Detalles: " . ($edu['description'] ?? '') . "\n";
        }
        $text .= "\nCOMPETENCIAS Y HABILIDADES:\n";
        $skills = array_map(fn($s) => $s['skill_name'] . ' (' . $s['level'] . ')', $cv['skills']);
        $text .= implode(', ', $skills) . "\n";

        $text .= "\nIDIOMAS:\n";
        $langs = array_map(fn($l) => $l['language_name'] . ' (' . $l['proficiency'] . ')', $cv['languages']);
        $text .= implode(', ', $langs) . "\n";

        return $text;
    }

    // ==========================================
    // VIDEO CV (Máx 5 min, YouTube o Local)
    // ==========================================
    public static function getVideoCVs(int $userId): array {
        $db = \getDB();
        $stmt = $db->prepare("SELECT * FROM video_cvs WHERE user_id = :uid ORDER BY version_number DESC");
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function saveVideoCV(int $userId, array $data): int {
        $db = \getDB();

        // Obtener siguiente número de versión
        $stmt = $db->prepare("SELECT COALESCE(MAX(version_number), 0) + 1 FROM video_cvs WHERE user_id = :uid");
        $stmt->execute(['uid' => $userId]);
        $nextVersion = (int)$stmt->fetchColumn();

        $stmt = $db->prepare("
            INSERT INTO video_cvs (
                user_id, version_number, title, video_type, video_url,
                stored_filename, duration_seconds, candidate_notes, is_active, created_at
            ) VALUES (
                :uid, :ver, :title, :type, :url,
                :file, :duration, :notes, 1, NOW()
            )
        ");

        $stmt->execute([
            'uid' => $userId,
            'ver' => $nextVersion,
            'title' => $data['title'] ?? ('Video CV v' . $nextVersion),
            'type' => $data['video_type'] ?? 'youtube',
            'url' => $data['video_url'] ?? null,
            'file' => $data['stored_filename'] ?? null,
            'duration' => (int)($data['duration_seconds'] ?? 0),
            'notes' => $data['candidate_notes'] ?? null,
        ]);

        $vidId = (int)$db->lastInsertId();

        NotificationService::notifyAdminsForCandidateAction(
            $userId,
            'Nuevo Video-Currículum publicado',
            "El candidato ha subido la versión {$nextVersion} de su Video CV.",
            'video_cv',
            'video_cv',
            $vidId
        );

        return $vidId;
    }

    public static function addCounselorFeedbackToVideo(int $videoId, int $orientadorId, string $feedback): void {
        $db = \getDB();
        $stmt = $db->prepare("UPDATE video_cvs SET counselor_feedback = :fb WHERE id = :id");
        $stmt->execute(['fb' => $feedback, 'id' => $videoId]);

        $stmt = $db->prepare("SELECT user_id, version_number FROM video_cvs WHERE id = :id");
        $stmt->execute(['id' => $videoId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            NotificationService::create(
                (int)$row['user_id'],
                $orientadorId,
                'Feedback recibido sobre tu Video CV',
                "Tu orientador ha evaluado la versión {$row['version_number']} de tu Video Currículum.",
                'video_feedback',
                'video_cv',
                $videoId
            );
        }
    }
}
