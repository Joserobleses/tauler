<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/app.php';

$db = getDB();

$queries = [
    // 1. Ampliaciones en job_applications
    "ALTER TABLE job_applications ADD COLUMN offer_url VARCHAR(500) NULL AFTER reference_applied",
    "ALTER TABLE job_applications ADD COLUMN salary_range VARCHAR(100) NULL AFTER location",
    "ALTER TABLE job_applications ADD COLUMN requirements TEXT NULL AFTER notes",
    "ALTER TABLE job_applications ADD COLUMN full_description MEDIUMTEXT NULL AFTER requirements",

    // 2. Ampliaciones en appointments
    "ALTER TABLE appointments ADD COLUMN meeting_room_id VARCHAR(100) NULL AFTER meeting_url",
    "ALTER TABLE appointments ADD COLUMN has_whiteboard TINYINT(1) NOT NULL DEFAULT 1 AFTER meeting_room_id",

    // 3. CV Digital Profiles
    "CREATE TABLE IF NOT EXISTS cv_profiles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL UNIQUE,
        headline VARCHAR(200) NULL,
        summary TEXT NULL,
        location VARCHAR(150) NULL,
        website_url VARCHAR(255) NULL,
        linkedin_url VARCHAR(255) NULL,
        github_url VARCHAR(255) NULL,
        driving_license VARCHAR(50) NULL,
        availability VARCHAR(100) NULL,
        gdpr_ai_consent TINYINT(1) NOT NULL DEFAULT 0,
        gdpr_ai_consent_at TIMESTAMP NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX (user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    // 4. CV Experiences
    "CREATE TABLE IF NOT EXISTS cv_experiences (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        position VARCHAR(180) NOT NULL,
        company VARCHAR(180) NOT NULL,
        location VARCHAR(150) NULL,
        start_date DATE NULL,
        end_date DATE NULL,
        is_current TINYINT(1) NOT NULL DEFAULT 0,
        description TEXT NULL,
        sort_order INT NOT NULL DEFAULT 0,
        INDEX (user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    // 5. CV Educations
    "CREATE TABLE IF NOT EXISTS cv_educations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        institution VARCHAR(180) NOT NULL,
        degree VARCHAR(180) NOT NULL,
        field_of_study VARCHAR(180) NULL,
        start_date DATE NULL,
        end_date DATE NULL,
        is_current TINYINT(1) NOT NULL DEFAULT 0,
        description TEXT NULL,
        sort_order INT NOT NULL DEFAULT 0,
        INDEX (user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    // 6. CV Skills
    "CREATE TABLE IF NOT EXISTS cv_skills (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        skill_name VARCHAR(100) NOT NULL,
        level VARCHAR(50) NULL DEFAULT 'intermedio',
        category VARCHAR(50) NULL DEFAULT 'tecnica',
        sort_order INT NOT NULL DEFAULT 0,
        INDEX (user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    // 7. CV Languages
    "CREATE TABLE IF NOT EXISTS cv_languages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        language_name VARCHAR(100) NOT NULL,
        proficiency VARCHAR(50) NOT NULL DEFAULT 'B2',
        sort_order INT NOT NULL DEFAULT 0,
        INDEX (user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    // 8. Video CV
    "CREATE TABLE IF NOT EXISTS video_cvs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        version_number INT NOT NULL DEFAULT 1,
        title VARCHAR(180) NOT NULL,
        video_type ENUM('youtube', 'local') NOT NULL DEFAULT 'youtube',
        video_url VARCHAR(500) NULL,
        stored_filename VARCHAR(255) NULL,
        duration_seconds INT NOT NULL DEFAULT 0,
        candidate_notes TEXT NULL,
        counselor_feedback TEXT NULL,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX (user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    // 9. External Job Platforms with secure encrypted passwords
    "CREATE TABLE IF NOT EXISTS platforms (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        platform_name VARCHAR(150) NOT NULL,
        website_url VARCHAR(500) NOT NULL,
        username VARCHAR(180) NULL,
        encrypted_password TEXT NULL,
        category VARCHAR(100) NULL DEFAULT 'general',
        notes TEXT NULL,
        api_docs_url VARCHAR(500) NULL,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX (user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    // 10. Counselor Notes
    "CREATE TABLE IF NOT EXISTS counselor_notes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        orientador_id INT NOT NULL,
        candidato_id INT NOT NULL,
        is_private TINYINT(1) NOT NULL DEFAULT 1,
        title VARCHAR(180) NOT NULL,
        content MEDIUMTEXT NOT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX (orientador_id),
        INDEX (candidato_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    // 11. Counselor Tasks / Goals
    "CREATE TABLE IF NOT EXISTS counselor_tasks (
        id INT AUTO_INCREMENT PRIMARY KEY,
        orientador_id INT NOT NULL,
        candidato_id INT NOT NULL,
        title VARCHAR(180) NOT NULL,
        description TEXT NULL,
        due_date DATE NULL,
        status ENUM('pending', 'in_progress', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
        counselor_feedback TEXT NULL,
        completed_at TIMESTAMP NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX (orientador_id),
        INDEX (candidato_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    // 12. Notifications
    "CREATE TABLE IF NOT EXISTS notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        sender_id INT NULL,
        title VARCHAR(180) NOT NULL,
        message TEXT NOT NULL,
        action_type VARCHAR(50) NOT NULL DEFAULT 'info',
        entity_type VARCHAR(50) NULL,
        entity_id INT NULL,
        is_read TINYINT(1) NOT NULL DEFAULT 0,
        data_payload JSON NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX (user_id),
        INDEX (is_read),
        INDEX (action_type)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    // 13. Notification Groups & Members
    "CREATE TABLE IF NOT EXISTS notification_groups (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        description VARCHAR(255) NULL,
        group_type ENUM('admins', 'candidatos', 'mixed') NOT NULL DEFAULT 'mixed',
        created_by INT NOT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    "CREATE TABLE IF NOT EXISTS notification_group_members (
        id INT AUTO_INCREMENT PRIMARY KEY,
        group_id INT NOT NULL,
        user_id INT NOT NULL,
        added_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uq_group_user (group_id, user_id),
        INDEX (group_id),
        INDEX (user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    // 14. Chat Conversations & Messages
    "CREATE TABLE IF NOT EXISTS chat_conversations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user1_id INT NOT NULL,
        user2_id INT NOT NULL,
        last_message_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uq_users (user1_id, user2_id),
        INDEX (user1_id),
        INDEX (user2_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    "CREATE TABLE IF NOT EXISTS chat_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        conversation_id INT NOT NULL,
        sender_id INT NOT NULL,
        message TEXT NOT NULL,
        attachment_id INT NULL,
        is_read TINYINT(1) NOT NULL DEFAULT 0,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX (conversation_id),
        INDEX (sender_id),
        INDEX (is_read)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    // 15. AI CV Reviews & Audit Logs (EU AI Act & RGPD)
    "CREATE TABLE IF NOT EXISTS ai_reviews (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        orientador_id INT NOT NULL,
        cv_text_anonymized MEDIUMTEXT NOT NULL,
        strengths TEXT NULL,
        weaknesses TEXT NULL,
        missing_keywords TEXT NULL,
        sector_match_score INT NULL DEFAULT 0,
        orientador_notes MEDIUMTEXT NULL,
        status ENUM('draft_orientador', 'approved_to_candidate', 'rejected') NOT NULL DEFAULT 'draft_orientador',
        consent_confirmed TINYINT(1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        approved_at TIMESTAMP NULL,
        INDEX (user_id),
        INDEX (orientador_id),
        INDEX (status)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    "CREATE TABLE IF NOT EXISTS ai_audit_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        orientador_id INT NOT NULL,
        action_name VARCHAR(100) NOT NULL,
        model_used VARCHAR(100) NOT NULL DEFAULT 'local-rule-engine',
        anonymization_stats JSON NULL,
        ip_address VARCHAR(45) NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX (user_id),
        INDEX (orientador_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    // 16. Sponsors
    "CREATE TABLE IF NOT EXISTS sponsors (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(180) NOT NULL,
        logo_url VARCHAR(500) NULL,
        website_url VARCHAR(500) NULL,
        description TEXT NULL,
        sort_order INT NOT NULL DEFAULT 0,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
];

foreach ($queries as $q) {
    try {
        $db->exec($q);
        echo "OK: " . substr(trim($q), 0, 45) . "...\n";
    } catch (\Throwable $e) {
        if (str_contains($e->getMessage(), 'Duplicate column')) {
            echo "Already exists: " . substr(trim($q), 0, 45) . "...\n";
        } else {
            echo "Notice: " . $e->getMessage() . "\n";
        }
    }
}
echo "Migration complete.\n";
