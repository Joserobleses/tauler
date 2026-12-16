<?php
declare(strict_types=1);

namespace App;

class CalendarService {
    /**
     * Obtiene todos los eventos de un mes concreto para el usuario (o todos si es admin).
     * Devuelve array agrupado por fecha: ['YYYY-MM-DD' => [eventos...]]
     */
    public static function getEventsForMonth(int $year, int $month, ?int $userId = null): array {
        $db = \getDB();
        $firstDay = sprintf('%04d-%02d-01', $year, $month);
        $lastDay = date('Y-m-t', strtotime($firstDay));

        $events = [];

        $userWhere = $userId !== null ? "AND user_id = :user_id" : "";
        $params = $userId !== null ? ['user_id' => $userId] : [];

        // 1. Candidaturas (fecha de inscripción)
        $sql = "SELECT id, position AS title, application_date AS event_date, 'job' AS type,
                       CONCAT(position, ' @ ', company) AS full_title
                FROM job_applications
                WHERE is_archived = 0 AND application_date BETWEEN :first AND :last {$userWhere}";
        $stmt = $db->prepare($sql);
        $stmt->execute(array_merge(['first' => $firstDay, 'last' => $lastDay], $params));
        foreach ($stmt->fetchAll() as $row) {
            $events[$row['event_date']][] = $row;
        }

        // 2. Formaciones (fecha de inicio)
        $sql = "SELECT id, course_name AS title, start_date AS event_date, 'training' AS type,
                       course_name AS full_title
                FROM trainings
                WHERE is_archived = 0 AND start_date BETWEEN :first AND :last {$userWhere}";
        $stmt = $db->prepare($sql);
        $stmt->execute(array_merge(['first' => $firstDay, 'last' => $lastDay], $params));
        foreach ($stmt->fetchAll() as $row) {
            $events[$row['event_date']][] = $row;
        }

        // 3. Autocandidaturas (fecha de envío)
        $sql = "SELECT id, company AS title, submission_date AS event_date, 'self_app' AS type,
                       CONCAT(company, ' - ', position_area) AS full_title
                FROM self_applications
                WHERE is_archived = 0 AND submission_date BETWEEN :first AND :last {$userWhere}";
        $stmt = $db->prepare($sql);
        $stmt->execute(array_merge(['first' => $firstDay, 'last' => $lastDay], $params));
        foreach ($stmt->fetchAll() as $row) {
            $events[$row['event_date']][] = $row;
        }

        // 4. Citas
        $sql = "SELECT id, title, appointment_date AS event_date, 'appointment' AS type,
                       appointment_time, location, title AS full_title
                FROM appointments
                WHERE is_archived = 0 AND appointment_date BETWEEN :first AND :last {$userWhere}";
        $stmt = $db->prepare($sql);
        $stmt->execute(array_merge(['first' => $firstDay, 'last' => $lastDay], $params));
        foreach ($stmt->fetchAll() as $row) {
            $events[$row['event_date']][] = $row;
        }

        ksort($events);
        return $events;
    }

    /**
     * Próximas citas desde hoy.
     */
    public static function getUpcomingAppointments(?int $userId = null, int $limit = 5): array {
        $db = \getDB();
        $today = date('Y-m-d');
        $userWhere = $userId !== null ? "AND user_id = :user_id" : "";
        $params = $userId !== null ? ['user_id' => $userId, 'today' => $today] : ['today' => $today];

        $sql = "SELECT * FROM appointments
                WHERE is_archived = 0 AND appointment_date >= :today {$userWhere}
                ORDER BY appointment_date ASC, appointment_time ASC
                LIMIT {$limit}";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function getAppointment(int $id): ?array {
        $db = \getDB();
        $stmt = $db->prepare("SELECT * FROM appointments WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function relatedOptions(int $userId): array {
        $db = \getDB();
        $options = [];

        $stmt = $db->prepare("SELECT id, CONCAT(position, ' @ ', company) AS label FROM job_applications WHERE user_id = :u AND is_archived = 0 ORDER BY id DESC LIMIT 50");
        $stmt->execute(['u' => $userId]);
        foreach ($stmt->fetchAll() as $r) $options[] = ['type' => 'job', 'id' => (int)$r['id'], 'label' => '📋 ' . $r['label']];

        $stmt = $db->prepare("SELECT id, course_name AS label FROM trainings WHERE user_id = :u AND is_archived = 0 ORDER BY id DESC LIMIT 50");
        $stmt->execute(['u' => $userId]);
        foreach ($stmt->fetchAll() as $r) $options[] = ['type' => 'training', 'id' => (int)$r['id'], 'label' => '🎓 ' . $r['label']];

        $stmt = $db->prepare("SELECT id, CONCAT(company, ' - ', position_area) AS label FROM self_applications WHERE user_id = :u AND is_archived = 0 ORDER BY id DESC LIMIT 50");
        $stmt->execute(['u' => $userId]);
        foreach ($stmt->fetchAll() as $r) $options[] = ['type' => 'self_app', 'id' => (int)$r['id'], 'label' => '📨 ' . $r['label']];

        return $options;
    }
}