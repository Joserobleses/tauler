<?php
declare(strict_types=1);

namespace App;

use PDO;
use DateTime;

class Router {
    public static function dispatch(string $uri): void {
        $public = [
            'login', 'auth/login',
            'legal', 'legal/aviso', 'legal/privacidad', 'legal/cookies', 'legal/accesibilidad',
        ];
        $authPages = ['login', 'auth/login'];
        $isAuth = Auth::check();

        if (!$isAuth && !in_array($uri, $public, true)) {
            self::redirect('login');
        }
        if ($isAuth && in_array($uri, $authPages, true)) {
            self::redirect('dashboard');
        }

        match (true) {
            $uri === 'login' => self::view('login'),
            $uri === 'auth/login' => self::authLogin(),

            // PÁGINAS LEGALES PÚBLICAS
            $uri === 'legal' => self::redirect('legal/aviso'),
            $uri === 'legal/aviso' => self::legal('aviso'),
            $uri === 'legal/privacidad' => self::legal('privacidad'),
            $uri === 'legal/cookies' => self::legal('cookies'),
            $uri === 'legal/accesibilidad' => self::legal('accesibilidad'),
            $uri === '' || $uri === 'dashboard' => self::view('dashboard'),
            $uri === 'logout' => self::logout(),

            $uri === 'preview-attachment' => self::previewAttachment(),

            // JOBS
            $uri === 'jobs' => self::view('jobs/index'),
            $uri === 'jobs/create' => self::jobsForm(null),
            $uri === 'jobs/store' => self::jobsStore(),
            $uri === 'jobs/edit' => self::jobsForm(isset($_GET['id']) ? (int)$_GET['id'] : null),
            $uri === 'jobs/update' => self::jobsUpdate(),
            $uri === 'jobs/archive' => self::jobsArchive(),

            // TRAININGS
            $uri === 'trainings' => self::view('trainings/index'),
            $uri === 'trainings/create' => self::trainingsForm(null),
            $uri === 'trainings/store' => self::trainingsStore(),
            $uri === 'trainings/edit' => self::trainingsForm(isset($_GET['id']) ? (int)$_GET['id'] : null),
            $uri === 'trainings/update' => self::trainingsUpdate(),
            $uri === 'trainings/archive' => self::trainingsArchive(),

            // SELF APPLICATIONS
            $uri === 'self-applications' => self::view('self-applications/index'),
            $uri === 'self-applications/create' => self::selfAppsForm(null),
            $uri === 'self-applications/store' => self::selfAppsStore(),
            $uri === 'self-applications/edit' => self::selfAppsForm(isset($_GET['id']) ? (int)$_GET['id'] : null),
            $uri === 'self-applications/update' => self::selfAppsUpdate(),
            $uri === 'self-applications/archive' => self::selfAppsArchive(),

            // AGENDA & CITAS
            $uri === 'appointments' => self::view('appointments/index'),
            $uri === 'appointments/create' => self::appointmentsForm(null),
            $uri === 'appointments/store' => self::appointmentsStore(),
            $uri === 'appointments/edit' => self::appointmentsForm(isset($_GET['id']) ? (int)$_GET['id'] : null),
            $uri === 'appointments/update' => self::appointmentsUpdate(),
            $uri === 'appointments/archive' => self::appointmentsArchive(),
            $uri === 'calendar' => self::view('calendar/index'),

            // DETALLES
            $uri === 'jobs/detail' => self::detail('job', 'job_applications'),
            $uri === 'jobs/detail/contact' => self::detailContact('job', 'job_applications', 'jobs/detail'),
            $uri === 'jobs/detail/step' => self::detailStep('job', 'job_applications', 'jobs/detail'),
            $uri === 'jobs/detail/step/delete' => self::detailStepDelete('job', 'jobs/detail'),
            $uri === 'jobs/detail/upload' => self::detailUpload('job', 'job_applications', 'jobs/detail'),
            $uri === 'jobs/detail/download' => self::detailDownload('job'),
            $uri === 'jobs/detail/attachment/delete' => self::detailAttachmentDelete('job', 'jobs/detail'),

            $uri === 'trainings/detail' => self::detail('training', 'trainings'),
            $uri === 'trainings/detail/contact' => self::detailContact('training', 'trainings', 'trainings/detail'),
            $uri === 'trainings/detail/step' => self::detailStep('training', 'trainings', 'trainings/detail'),
            $uri === 'trainings/detail/step/delete' => self::detailStepDelete('training', 'trainings/detail'),
            $uri === 'trainings/detail/upload' => self::detailUpload('training', 'trainings', 'trainings/detail'),
            $uri === 'trainings/detail/download' => self::detailDownload('training'),
            $uri === 'trainings/detail/attachment/delete' => self::detailAttachmentDelete('training', 'trainings/detail'),

            $uri === 'self-applications/detail' => self::detail('self_app', 'self_applications'),
            $uri === 'self-applications/detail/contact' => self::detailContact('self_app', 'self_applications', 'self-applications/detail'),
            $uri === 'self-applications/detail/step' => self::detailStep('self_app', 'self_applications', 'self-applications/detail'),
            $uri === 'self-applications/detail/step/delete' => self::detailStepDelete('self_app', 'self-applications/detail'),
            $uri === 'self-applications/detail/upload' => self::detailUpload('self_app', 'self_applications', 'self-applications/detail'),
            $uri === 'self-applications/detail/download' => self::detailDownload('self_app'),
            $uri === 'self-applications/detail/attachment/delete' => self::detailAttachmentDelete('self_app', 'self-applications/detail'),

            // CV DIGITAL 1-PÁGINA
            $uri === 'cv' => self::view('cv/index'),
            $uri === 'cv/view' => self::view('cv/view'),
            $uri === 'cv/profile/save' => self::cvProfileSave(),
            $uri === 'cv/experience/save' => self::cvExperienceSave(),
            $uri === 'cv/experience/delete' => self::cvExperienceDelete(),
            $uri === 'cv/education/save' => self::cvEducationSave(),
            $uri === 'cv/education/delete' => self::cvEducationDelete(),
            $uri === 'cv/skill/save' => self::cvSkillSave(),
            $uri === 'cv/skill/delete' => self::cvSkillDelete(),
            $uri === 'cv/language/save' => self::cvLanguageSave(),
            $uri === 'cv/language/delete' => self::cvLanguageDelete(),

            // VIDEO CV
            $uri === 'video-cv' => self::view('video-cv/index'),
            $uri === 'video-cv/store' => self::videoCvStore(),
            $uri === 'video-cv/feedback' => self::videoCvFeedback(),

            // PLATAFORMAS DE EMPLEO
            $uri === 'platforms' => self::view('platforms/index'),
            $uri === 'platforms/create' => self::platformsForm(null),
            $uri === 'platforms/edit' => self::platformsForm(isset($_GET['id']) ? (int)$_GET['id'] : null),
            $uri === 'platforms/store' => self::platformsStore(),
            $uri === 'platforms/update' => self::platformsUpdate(),
            $uri === 'platforms/delete' => self::platformsDelete(),

            // CHAT & MENSAJERÍA
            $uri === 'chat' => self::view('chat/index'),
            $uri === 'chat/send' => self::chatSend(),

            // VIDEOLLAMADAS MEET CON PIZARRA
            $uri === 'meet' => self::view('meet/index'),
            $uri === 'meet/room' => self::view('meet/room'),

            // COPILOTO IA ÉTICO (RGPD & EU AI ACT)
            $uri === 'ai/review' => self::view('ai/review'),
            $uri === 'ai/request' => self::aiRequest(),
            $uri === 'ai/approve' => self::aiApprove(),
            $uri === 'ai/audit-logs' => self::view('ai/audit_logs'),

            // ESPACIO ORIENTADOR
            $uri === 'counselor/candidates' => self::view('counselor/candidates'),
            $uri === 'counselor/candidate-detail' => self::view('counselor/candidate_detail'),
            $uri === 'counselor/activity' => self::view('counselor/activity'),
            $uri === 'counselor/notes/save' => self::counselorNotesSave(),
            $uri === 'counselor/notes/delete' => self::counselorNotesDelete(),
            $uri === 'counselor/tasks/save' => self::counselorTasksSave(),
            $uri === 'counselor/tasks/status' => self::counselorTasksStatus(),
            $uri === 'counselor/tasks/delete' => self::counselorTasksDelete(),

            // NOTIFICACIONES & GRUPOS
            $uri === 'notifications' => self::view('notifications/index'),
            $uri === 'notifications/read' => self::notificationsRead(),
            $uri === 'notifications/read-all' => self::notificationsReadAll(),
            $uri === 'notifications/groups' => self::view('notifications/groups'),
            $uri === 'notifications/groups/store' => self::notificationsGroupStore(),
            $uri === 'notifications/groups/send' => self::notificationsGroupSend(),

            // PATROCINADORES
            $uri === 'sponsors' => self::view('sponsors/index'),
            $uri === 'sponsors/create' => self::sponsorsForm(null),
            $uri === 'sponsors/edit' => self::sponsorsForm(isset($_GET['id']) ? (int)$_GET['id'] : null),
            $uri === 'sponsors/store' => self::sponsorsStore(),
            $uri === 'sponsors/update' => self::sponsorsUpdate(),
            $uri === 'sponsors/delete' => self::sponsorsDelete(),

            // EXPORTACIÓN, IMPORTACIÓN Y BACKUPS
            $uri === 'export/json' => self::exportJson(),
            $uri === 'import/json' => self::importJson(),
            $uri === 'export/csv' => self::exportCsv(),
            $uri === 'backups' => self::view('backups/index'),
            $uri === 'backups/create' => self::backupsCreate(),
            $uri === 'history' => self::view('history/index'),
            $uri === 'history/restore' => self::historyRestore(),
            $uri === 'history/delete' => self::historyDelete(),
            $uri === 'data/reset' => self::dataReset(),

            // PRIVACIDAD & DERECHO AL OLVIDO
            $uri === 'privacy' => self::view('privacy/index'),
            $uri === 'privacy/erasure' => self::privacyErasure(),
            $uri === 'help' => self::view('help/index'),

            // ADMIN
            $uri === 'admin/settings/languages' => self::adminLanguages(),
            $uri === 'admin/settings/languages/save' => self::adminLanguagesSave(),
            $uri === 'admin/organization' => self::adminOrganization(),
            $uri === 'admin/organization/save' => self::adminOrganizationSave(),
            $uri === 'admin/options' => self::adminOptions(),
            $uri === 'admin/options/create' => self::adminOptionsForm(null),
            $uri === 'admin/options/store' => self::adminOptionsStore(),
            $uri === 'admin/options/edit' => self::adminOptionsForm(isset($_GET['id']) ? (int)$_GET['id'] : null),
            $uri === 'admin/options/update' => self::adminOptionsUpdate(),
            $uri === 'admin/options/toggle' => self::adminOptionsToggle(),

            default => self::notFound(),
        };
    }

    private static function view(string $view): void {
        $viewFile = dirname(__DIR__) . "/templates/{$view}.php";
        if (!file_exists($viewFile)) self::notFound();
        require $viewFile;
        exit;
    }

    private static function legal(string $section = 'aviso'): void {
        $allowed = ['aviso', 'privacidad', 'cookies', 'accesibilidad'];
        if (!in_array($section, $allowed, true)) {
            $section = 'aviso';
        }
        $T = I18n::legal();
        $pageTitle = $T['legal_' . $section . '_title'] ?? '';
        require dirname(__DIR__) . '/templates/legal/index.php';
        exit;
    }

    private static function notFound(): void {
        http_response_code(404);
        echo '<h1>404 - No encontrado</h1><p><a href="' . base_url('dashboard') . '">Volver al inicio</a></p>';
        exit;
    }

    private static function redirect(string $path): void {
        header('Location: ' . base_url($path));
        exit;
    }

    private static function requireAdmin(): void {
        if (!Auth::isAdmin()) {
            http_response_code(403);
            exit('Acceso denegado. Se requieren permisos de orientador o administrador.');
        }
    }

    private static function authLogin(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('login');
        verify_csrf();

        $result = Auth::attemptWithResult(
            trim((string)($_POST['email'] ?? '')),
            (string)($_POST['password'] ?? '')
        );

        if ($result['success']) {
            self::redirect('dashboard');
        }

        $errorMessage = $result['message'] ?: __('login_error');
        flash('error', $errorMessage);
        self::redirect('login#acceso');
    }

    private static function logout(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('dashboard');
        verify_csrf();
        Auth::logout();
        self::redirect('login');
    }

    private static function getRecord(string $table, int $id): ?array {
        $db = \getDB();
        $stmt = $db->prepare("SELECT * FROM {$table} WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    private static function canManage(array $record): bool {
        if (Auth::isAdmin()) return true;
        return (int)$record['user_id'] === (int)(Auth::user()['id'] ?? 0);
    }

    private static function parseDate(string $date): ?string {
        $date = trim($date);
        if ($date === '') return null;
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) return $date;
        if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/', $date, $m)) {
            return sprintf('%04d-%02d-%02d', (int)$m[3], (int)$m[2], (int)$m[1]);
        }
        return null;
    }

    // JOBS
    private static function jobsForm(?int $id): void {
        $job = null;
        if ($id) {
            $job = self::getRecord('job_applications', $id);
            if (!$job || !self::canManage($job)) { http_response_code(403); exit('Acceso denegado.'); }
        }
        require dirname(__DIR__) . '/templates/jobs/form.php';
        exit;
    }

    private static function jobsStore(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('jobs');
        verify_csrf();
        $user = Auth::user();
        $position = trim((string)($_POST['position'] ?? ''));
        $company = trim((string)($_POST['company'] ?? ''));
        if ($position === '' || $company === '') {
            flash('error', __('fields_required'));
            self::redirect('jobs/create');
        }

        $db = \getDB();
        $stmt = $db->prepare("
            INSERT INTO job_applications (user_id, position, company, portal_seen, reference_seen, portal_applied, reference_applied, location, application_date, salary_range, offer_url, status, notes, requirements, full_description, is_archived, created_at)
            VALUES (:uid, :pos, :comp, :pse, :rse, :pap, :rap, :loc, :adate, :sal, :url, :stat, :notes, :req, :fdesc, 0, NOW())
        ");
        $stmt->execute([
            'uid' => $user['id'],
            'pos' => $position,
            'comp' => $company,
            'pse' => trim((string)($_POST['portal_seen'] ?? '')) ?: null,
            'rse' => trim((string)($_POST['reference_seen'] ?? '')) ?: null,
            'pap' => trim((string)($_POST['portal_applied'] ?? '')) ?: null,
            'rap' => trim((string)($_POST['reference_applied'] ?? '')) ?: null,
            'loc' => trim((string)($_POST['location'] ?? '')) ?: null,
            'adate' => self::parseDate((string)($_POST['application_date'] ?? '')) ?: date('Y-m-d'),
            'sal' => trim((string)($_POST['salary_range'] ?? '')) ?: null,
            'url' => trim((string)($_POST['offer_url'] ?? '')) ?: null,
            'stat' => trim((string)($_POST['status'] ?? 'inscrito')),
            'notes' => trim((string)($_POST['notes'] ?? '')) ?: null,
            'req' => trim((string)($_POST['requirements'] ?? '')) ?: null,
            'fdesc' => trim((string)($_POST['full_description'] ?? '')) ?: null,
        ]);
        $newId = (int)$db->lastInsertId();

        NotificationService::notifyAdminsForCandidateAction(
            (int)$user['id'],
            'Nueva oferta de trabajo agregada',
            "El candidato se inscribió/guardó la oferta: {$position} en {$company}",
            'job_create',
            'job',
            $newId
        );

        flash('success', __('jobs_saved'));
        self::redirect('jobs');
    }

    private static function jobsUpdate(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('jobs');
        verify_csrf();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $job = self::getRecord('job_applications', $id);
        if (!$job || !self::canManage($job)) { http_response_code(403); exit('Acceso denegado.'); }

        $position = trim((string)($_POST['position'] ?? ''));
        $company = trim((string)($_POST['company'] ?? ''));
        if ($position === '' || $company === '') {
            flash('error', __('fields_required'));
            self::redirect("jobs/edit?id={$id}");
        }

        $db = \getDB();
        $stmt = $db->prepare("
            UPDATE job_applications SET
                position = :pos, company = :comp, portal_seen = :pse, reference_seen = :rse,
                portal_applied = :pap, reference_applied = :rap, location = :loc, application_date = :adate,
                salary_range = :sal, offer_url = :url, status = :stat, notes = :notes,
                requirements = :req, full_description = :fdesc
            WHERE id = :id
        ");
        $stmt->execute([
            'pos' => $position,
            'comp' => $company,
            'pse' => trim((string)($_POST['portal_seen'] ?? '')) ?: null,
            'rse' => trim((string)($_POST['reference_seen'] ?? '')) ?: null,
            'pap' => trim((string)($_POST['portal_applied'] ?? '')) ?: null,
            'rap' => trim((string)($_POST['reference_applied'] ?? '')) ?: null,
            'loc' => trim((string)($_POST['location'] ?? '')) ?: null,
            'adate' => self::parseDate((string)($_POST['application_date'] ?? '')) ?: date('Y-m-d'),
            'sal' => trim((string)($_POST['salary_range'] ?? '')) ?: null,
            'url' => trim((string)($_POST['offer_url'] ?? '')) ?: null,
            'stat' => trim((string)($_POST['status'] ?? 'inscrito')),
            'notes' => trim((string)($_POST['notes'] ?? '')) ?: null,
            'req' => trim((string)($_POST['requirements'] ?? '')) ?: null,
            'fdesc' => trim((string)($_POST['full_description'] ?? '')) ?: null,
            'id' => $id,
        ]);

        flash('success', __('jobs_updated'));
        self::redirect('jobs');
    }

    private static function jobsArchive(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('jobs');
        verify_csrf();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $job = self::getRecord('job_applications', $id);
        if (!$job || !self::canManage($job)) { http_response_code(403); exit('Acceso denegado.'); }

        $db = \getDB();
        $db->prepare("UPDATE job_applications SET is_archived = 1 WHERE id = :id")->execute(['id' => $id]);
        flash('success', __('jobs_archived'));
        self::redirect('jobs');
    }

    // TRAININGS
    private static function trainingsForm(?int $id): void {
        $training = null;
        if ($id) {
            $training = self::getRecord('trainings', $id);
            if (!$training || !self::canManage($training)) { http_response_code(403); exit('Acceso denegado.'); }
        }
        require dirname(__DIR__) . '/templates/trainings/form.php';
        exit;
    }

    private static function trainingsStore(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('trainings');
        verify_csrf();
        $user = Auth::user();
        $courseName = trim((string)($_POST['course_name'] ?? ''));
        $organism = trim((string)($_POST['organism'] ?? ''));
        if ($courseName === '' || $organism === '') {
            flash('error', __('fields_required'));
            self::redirect('trainings/create');
        }

        $db = \getDB();
        $stmt = $db->prepare("
            INSERT INTO trainings (user_id, course_name, organism, modality, reference, location, schedule, start_date, end_date, status, notes, is_archived, created_at)
            VALUES (:uid, :cname, :org, :mod, :ref, :loc, :sch, :sdate, :edate, :stat, :notes, 0, NOW())
        ");
        $stmt->execute([
            'uid' => $user['id'],
            'cname' => $courseName,
            'org' => $organism,
            'mod' => trim((string)($_POST['modality'] ?? 'presencial')),
            'ref' => trim((string)($_POST['reference'] ?? '')) ?: null,
            'loc' => trim((string)($_POST['location'] ?? '')) ?: null,
            'sch' => trim((string)($_POST['schedule'] ?? '')) ?: null,
            'sdate' => self::parseDate((string)($_POST['start_date'] ?? '')) ?: null,
            'edate' => self::parseDate((string)($_POST['end_date'] ?? '')) ?: null,
            'stat' => trim((string)($_POST['status'] ?? 'preinscrito')),
            'notes' => trim((string)($_POST['notes'] ?? '')) ?: null,
        ]);

        flash('success', __('training_saved'));
        self::redirect('trainings');
    }

    private static function trainingsUpdate(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('trainings');
        verify_csrf();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $t = self::getRecord('trainings', $id);
        if (!$t || !self::canManage($t)) { http_response_code(403); exit('Acceso denegado.'); }

        $courseName = trim((string)($_POST['course_name'] ?? ''));
        $organism = trim((string)($_POST['organism'] ?? ''));
        if ($courseName === '' || $organism === '') {
            flash('error', __('fields_required'));
            self::redirect("trainings/edit?id={$id}");
        }

        $db = \getDB();
        $stmt = $db->prepare("
            UPDATE trainings SET
                course_name = :cname, organism = :org, modality = :mod, reference = :ref,
                location = :loc, schedule = :sch, start_date = :sdate, end_date = :edate,
                status = :stat, notes = :notes
            WHERE id = :id
        ");
        $stmt->execute([
            'cname' => $courseName,
            'org' => $organism,
            'mod' => trim((string)($_POST['modality'] ?? 'presencial')),
            'ref' => trim((string)($_POST['reference'] ?? '')) ?: null,
            'loc' => trim((string)($_POST['location'] ?? '')) ?: null,
            'sch' => trim((string)($_POST['schedule'] ?? '')) ?: null,
            'sdate' => self::parseDate((string)($_POST['start_date'] ?? '')) ?: null,
            'edate' => self::parseDate((string)($_POST['end_date'] ?? '')) ?: null,
            'stat' => trim((string)($_POST['status'] ?? 'preinscrito')),
            'notes' => trim((string)($_POST['notes'] ?? '')) ?: null,
            'id' => $id,
        ]);

        flash('success', __('training_updated'));
        self::redirect('trainings');
    }

    private static function trainingsArchive(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('trainings');
        verify_csrf();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $t = self::getRecord('trainings', $id);
        if (!$t || !self::canManage($t)) { http_response_code(403); exit('Acceso denegado.'); }

        $db = \getDB();
        $db->prepare("UPDATE trainings SET is_archived = 1 WHERE id = :id")->execute(['id' => $id]);
        flash('success', __('training_archived'));
        self::redirect('trainings');
    }

    // SELF APPLICATIONS
    private static function selfAppsForm(?int $id): void {
        $selfApp = null;
        if ($id) {
            $selfApp = self::getRecord('self_applications', $id);
            if (!$selfApp || !self::canManage($selfApp)) { http_response_code(403); exit('Acceso denegado.'); }
        }
        require dirname(__DIR__) . '/templates/self-applications/form.php';
        exit;
    }

    private static function selfAppsStore(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('self-applications');
        verify_csrf();
        $user = Auth::user();
        $company = trim((string)($_POST['company'] ?? ''));
        $pos = trim((string)($_POST['position_area'] ?? ''));
        if ($company === '' || $pos === '') {
            flash('error', __('fields_required'));
            self::redirect('self-applications/create');
        }

        $db = \getDB();
        $stmt = $db->prepare("
            INSERT INTO self_applications (user_id, company, position_area, submission_method, reference, location, submission_date, status, notes, is_archived, created_at)
            VALUES (:uid, :comp, :pos, :method, :ref, :loc, :sdate, :stat, :notes, 0, NOW())
        ");
        $stmt->execute([
            'uid' => $user['id'],
            'comp' => $company,
            'pos' => $pos,
            'method' => trim((string)($_POST['submission_method'] ?? 'email')),
            'ref' => trim((string)($_POST['reference'] ?? '')) ?: null,
            'loc' => trim((string)($_POST['location'] ?? '')) ?: null,
            'sdate' => self::parseDate((string)($_POST['submission_date'] ?? '')) ?: date('Y-m-d'),
            'stat' => trim((string)($_POST['status'] ?? 'enviada')),
            'notes' => trim((string)($_POST['notes'] ?? '')) ?: null,
        ]);

        flash('success', __('self_app_saved'));
        self::redirect('self-applications');
    }

    private static function selfAppsUpdate(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('self-applications');
        verify_csrf();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $sa = self::getRecord('self_applications', $id);
        if (!$sa || !self::canManage($sa)) { http_response_code(403); exit('Acceso denegado.'); }

        $company = trim((string)($_POST['company'] ?? ''));
        $pos = trim((string)($_POST['position_area'] ?? ''));
        if ($company === '' || $pos === '') {
            flash('error', __('fields_required'));
            self::redirect("self-applications/edit?id={$id}");
        }

        $db = \getDB();
        $stmt = $db->prepare("
            UPDATE self_applications SET
                company = :comp, position_area = :pos, submission_method = :method,
                reference = :ref, location = :loc, submission_date = :sdate,
                status = :stat, notes = :notes
            WHERE id = :id
        ");
        $stmt->execute([
            'comp' => $company,
            'pos' => $pos,
            'method' => trim((string)($_POST['submission_method'] ?? 'email')),
            'ref' => trim((string)($_POST['reference'] ?? '')) ?: null,
            'loc' => trim((string)($_POST['location'] ?? '')) ?: null,
            'sdate' => self::parseDate((string)($_POST['submission_date'] ?? '')) ?: date('Y-m-d'),
            'stat' => trim((string)($_POST['status'] ?? 'enviada')),
            'notes' => trim((string)($_POST['notes'] ?? '')) ?: null,
            'id' => $id,
        ]);

        flash('success', __('self_app_updated'));
        self::redirect('self-applications');
    }

    private static function selfAppsArchive(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('self-applications');
        verify_csrf();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $sa = self::getRecord('self_applications', $id);
        if (!$sa || !self::canManage($sa)) { http_response_code(403); exit('Acceso denegado.'); }

        $db = \getDB();
        $db->prepare("UPDATE self_applications SET is_archived = 1 WHERE id = :id")->execute(['id' => $id]);
        flash('success', __('self_app_archived'));
        self::redirect('self-applications');
    }

    // AGENDA / APPOINTMENTS & MAPS
    private static function appointmentsForm(?int $id): void {
        $app = null;
        if ($id) {
            $app = self::getRecord('appointments', $id);
            if (!$app || !self::canManage($app)) { http_response_code(403); exit('Acceso denegado.'); }
        }
        $ownerId = (int)($app['user_id'] ?? Auth::user()['id'] ?? 0);
        $relatedOptions = $ownerId > 0 ? CalendarService::relatedOptions($ownerId) : [];
        require dirname(__DIR__) . '/templates/appointments/form.php';
        exit;
    }

    private static function appointmentsStore(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('calendar');
        verify_csrf();
        $user = Auth::user();
        $title = trim((string)($_POST['title'] ?? ''));
        $date = self::parseDate((string)($_POST['appointment_date'] ?? ''));
        if ($title === '' || !$date) {
            flash('error', __('fields_required'));
            self::redirect('appointments/create');
        }

        $meetingRoom = trim((string)($_POST['meeting_room_id'] ?? ''));
        if ($meetingRoom === '' && !empty($_POST['generate_meet'])) {
            $meetingRoom = 'tauler-' . bin2hex(random_bytes(6));
        }

        $db = \getDB();
        $stmt = $db->prepare("
            INSERT INTO appointments (user_id, title, appointment_date, appointment_time, duration_minutes, location, zone, latitude, longitude, meeting_url, meeting_room_id, has_whiteboard, related_type, related_id, notes, created_by, is_archived, created_at)
            VALUES (:uid, :title, :adate, :atime, :dur, :loc, :zone, :lat, :lng, :murl, :mroom, :wb, :rtype, :rid, :notes, :cby, 0, NOW())
        ");
        $stmt->execute([
            'uid' => $user['id'],
            'title' => $title,
            'adate' => $date,
            'atime' => trim((string)($_POST['appointment_time'] ?? '')) ?: null,
            'dur' => (int)($_POST['duration_minutes'] ?? 30),
            'loc' => trim((string)($_POST['location'] ?? '')) ?: null,
            'zone' => trim((string)($_POST['zone'] ?? '')) ?: null,
            'lat' => !empty($_POST['latitude']) ? (float)$_POST['latitude'] : null,
            'lng' => !empty($_POST['longitude']) ? (float)$_POST['longitude'] : null,
            'murl' => trim((string)($_POST['meeting_url'] ?? '')) ?: null,
            'mroom' => $meetingRoom ?: null,
            'wb' => !empty($_POST['has_whiteboard']) ? 1 : 0,
            'rtype' => trim((string)($_POST['related_type'] ?? '')) ?: null,
            'rid' => !empty($_POST['related_id']) ? (int)$_POST['related_id'] : null,
            'notes' => trim((string)($_POST['notes'] ?? '')) ?: null,
            'cby' => $user['id'],
        ]);

        flash('success', __('agenda_saved'));
        self::redirect('calendar');
    }

    private static function appointmentsUpdate(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('calendar');
        verify_csrf();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $a = self::getRecord('appointments', $id);
        if (!$a || !self::canManage($a)) { http_response_code(403); exit('Acceso denegado.'); }

        $title = trim((string)($_POST['title'] ?? ''));
        $date = self::parseDate((string)($_POST['appointment_date'] ?? ''));
        if ($title === '' || !$date) {
            flash('error', __('fields_required'));
            self::redirect("appointments/edit?id={$id}");
        }

        $meetingRoom = trim((string)($_POST['meeting_room_id'] ?? ''));
        if ($meetingRoom === '' && !empty($_POST['generate_meet'])) {
            $meetingRoom = 'tauler-' . bin2hex(random_bytes(6));
        }

        $db = \getDB();
        $stmt = $db->prepare("
            UPDATE appointments SET
                title = :title, appointment_date = :adate, appointment_time = :atime,
                duration_minutes = :dur, location = :loc, zone = :zone,
                latitude = :lat, longitude = :lng, meeting_url = :murl,
                meeting_room_id = :mroom, has_whiteboard = :wb,
                related_type = :rtype, related_id = :rid, notes = :notes
            WHERE id = :id
        ");
        $stmt->execute([
            'title' => $title,
            'adate' => $date,
            'atime' => trim((string)($_POST['appointment_time'] ?? '')) ?: null,
            'dur' => (int)($_POST['duration_minutes'] ?? 30),
            'loc' => trim((string)($_POST['location'] ?? '')) ?: null,
            'zone' => trim((string)($_POST['zone'] ?? '')) ?: null,
            'lat' => !empty($_POST['latitude']) ? (float)$_POST['latitude'] : null,
            'lng' => !empty($_POST['longitude']) ? (float)$_POST['longitude'] : null,
            'murl' => trim((string)($_POST['meeting_url'] ?? '')) ?: null,
            'mroom' => $meetingRoom ?: null,
            'wb' => !empty($_POST['has_whiteboard']) ? 1 : 0,
            'rtype' => trim((string)($_POST['related_type'] ?? '')) ?: null,
            'rid' => !empty($_POST['related_id']) ? (int)$_POST['related_id'] : null,
            'notes' => trim((string)($_POST['notes'] ?? '')) ?: null,
            'id' => $id,
        ]);

        flash('success', __('agenda_updated'));
        self::redirect('calendar');
    }

    private static function appointmentsArchive(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('calendar');
        verify_csrf();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $a = self::getRecord('appointments', $id);
        if (!$a || !self::canManage($a)) { http_response_code(403); exit('Acceso denegado.'); }

        $db = \getDB();
        $db->prepare("UPDATE appointments SET is_archived = 1 WHERE id = :id")->execute(['id' => $id]);
        flash('success', __('agenda_archived'));
        self::redirect('calendar');
    }

    // DETALLES COMPARTIDOS
	/*
    private static function detail(string $type, string $table): void {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $item = self::getRecord($table, $id);
        if (!$item || !self::canManage($item)) { http_response_code(404); exit('Elemento no encontrado.'); }

        //$contacts = ContactService::getFor($type, $id);
		$contacts = ContactService::get($type, $id);
        //$steps = ProcessService::getStepsFor($type, $id);
		$steps = ProcessService::listFor($type, $id);
        $attachments = AttachmentService::listFor($type, $id);

        require dirname(__DIR__) . '/templates/_shared/detail.php';
        exit;
    }
*/

private static function detail(string $type, string $table): void {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    
    // 1. Cambiamos $item por $record para que coincida con la plantilla
    $record = self::getRecord($table, $id);
    if (!$record || !self::canManage($record)) { 
        http_response_code(404); 
        exit('Elemento no encontrado.'); 
    }

    // 2. Cambiamos $contacts por $contact (en singular) para que coincida con la plantilla
    $contact = ContactService::get($type, $id);
    
    $steps = ProcessService::listFor($type, $id);
    $attachments = AttachmentService::listFor($type, $id);

    // Definir las variables que falten si la plantilla las requiere (ej. $moduleTitle o $backUrl)
    $moduleTitle = ucfirst($table); 
    $backUrl = $table; 

    require dirname(__DIR__) . '/templates/_shared/detail.php';
    exit;
}


    private static function detailContact(string $type, string $table, string $backUrl): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect($backUrl);
        verify_csrf();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $item = self::getRecord($table, $id);
        if (!$item || !self::canManage($item)) { http_response_code(403); exit('Acceso denegado.'); }

        ContactService::saveFor($type, $id, (int)$item['user_id'], [
            'contact_name' => trim((string)($_POST['contact_name'] ?? '')),
            'contact_phone' => trim((string)($_POST['contact_phone'] ?? '')),
            'contact_email' => trim((string)($_POST['contact_email'] ?? '')),
            'contact_role' => trim((string)($_POST['contact_role'] ?? '')),
        ]);

        flash('success', __('detail_contact_saved'));
        self::redirect("{$backUrl}?id={$id}");
    }

    private static function detailStep(string $type, string $table, string $backUrl): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect($backUrl);
        verify_csrf();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $item = self::getRecord($table, $id);
        if (!$item || !self::canManage($item)) { http_response_code(403); exit('Acceso denegado.'); }

        $desc = trim((string)($_POST['description'] ?? ''));
        $date = self::parseDate((string)($_POST['step_date'] ?? '')) ?: date('Y-m-d');

        if ($desc !== '') {
            ProcessService::addStep($type, $id, (int)$item['user_id'], $desc, $date, (int)Auth::user()['id']);
            flash('success', __('detail_step_saved'));
        }
        self::redirect("{$backUrl}?id={$id}");
    }

    private static function detailStepDelete(string $type, string $backUrl): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect($backUrl);
        verify_csrf();
        $stepId = isset($_GET['step_id']) ? (int)$_GET['step_id'] : 0;
        $itemId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        ProcessService::deleteStep($stepId);
        flash('success', __('detail_step_deleted'));
        self::redirect("{$backUrl}?id={$itemId}");
    }

    private static function detailUpload(string $type, string $table, string $backUrl): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect($backUrl);
        verify_csrf();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $item = self::getRecord($table, $id);
        if (!$item || !self::canManage($item)) { http_response_code(403); exit('Acceso denegado.'); }

        if (!empty($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
            try {
                AttachmentService::store(
                    $_FILES['attachment'],
                    $type,
                    $id,
                    (int)$item['user_id'],
                    trim((string)($_POST['description'] ?? '')) ?: null,
                    trim((string)($_POST['category'] ?? 'general')) ?: null
                );
                flash('success', __('detail_attachment_saved'));
            } catch (\Throwable $e) {
                flash('error', $e->getMessage());
            }
        }
        self::redirect("{$backUrl}?id={$id}");
    }

    private static function detailDownload(string $type): void {
        $attId = isset($_GET['att_id']) ? (int)$_GET['att_id'] : 0;
        $att = AttachmentService::find($attId);
        if (!$att) { http_response_code(404); exit('Adjunto no encontrado.'); }
        if (!Auth::isAdmin() && (int)$att['user_id'] !== (int)Auth::user()['id']) {
            http_response_code(403); exit('Acceso denegado.');
        }

        $path = AttachmentService::getUploadDir() . '/' . $att['stored_name'];
        if (!file_exists($path)) { http_response_code(404); exit('Archivo no encontrado.'); }

        header('Content-Type: ' . $att['mime_type']);
        header('Content-Length: ' . $att['size_bytes']);
        header('Content-Disposition: attachment; filename="' . $att['original_name'] . '"');
        readfile($path);
        exit;
    }

    private static function detailAttachmentDelete(string $type, string $backUrl): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect($backUrl);
        verify_csrf();
        $attId = isset($_GET['att_id']) ? (int)$_GET['att_id'] : 0;
        $itemId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $att = AttachmentService::find($attId);
        if ($att && (Auth::isAdmin() || (int)$att['user_id'] === (int)Auth::user()['id'])) {
            AttachmentService::softDelete($attId);
            flash('success', __('detail_attachment_deleted'));
        }
        self::redirect("{$backUrl}?id={$itemId}");
    }

    private static function previewAttachment(): void {
        $attId = isset($_GET['att_id']) ? (int)$_GET['att_id'] : 0;
        $att = AttachmentService::find($attId);
        if (!$att) { http_response_code(404); exit('Adjunto no encontrado.'); }
        if (!Auth::isAdmin() && (int)$att['user_id'] !== (int)Auth::user()['id']) {
            http_response_code(403); exit('Acceso denegado.');
        }

        $path = AttachmentService::getUploadDir() . '/' . $att['stored_name'];
        if (!file_exists($path)) { http_response_code(404); exit('Archivo no encontrado.'); }

        header('Content-Type: ' . $att['mime_type']);
        header('Content-Length: ' . $att['size_bytes']);
        header('Content-Disposition: inline; filename="' . $att['original_name'] . '"');
        header('Cache-Control: private, max-age=3600');
        readfile($path);
        exit;
    }

    // CV DIGITAL ACTIONS
    private static function cvProfileSave(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('cv');
        verify_csrf();
        $user = Auth::user();
        CvService::saveProfile((int)$user['id'], $_POST);
        flash('success', 'Perfil y CV actualizados correctamente.');
        self::redirect('cv');
    }

    private static function cvExperienceSave(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('cv');
        verify_csrf();
        $user = Auth::user();
        $id = !empty($_POST['exp_id']) ? (int)$_POST['exp_id'] : null;
        CvService::saveExperience((int)$user['id'], $_POST, $id);
        flash('success', 'Experiencia guardada correctamente.');
        self::redirect('cv');
    }

    private static function cvExperienceDelete(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('cv');
        verify_csrf();
        $user = Auth::user();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        CvService::deleteExperience($id, (int)$user['id']);
        flash('success', 'Experiencia eliminada.');
        self::redirect('cv');
    }

    private static function cvEducationSave(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('cv');
        verify_csrf();
        $user = Auth::user();
        $id = !empty($_POST['edu_id']) ? (int)$_POST['edu_id'] : null;
        CvService::saveEducation((int)$user['id'], $_POST, $id);
        flash('success', 'Formación guardada correctamente.');
        self::redirect('cv');
    }

    private static function cvEducationDelete(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('cv');
        verify_csrf();
        $user = Auth::user();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        CvService::deleteEducation($id, (int)$user['id']);
        flash('success', 'Formación eliminada.');
        self::redirect('cv');
    }

    private static function cvSkillSave(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('cv');
        verify_csrf();
        $user = Auth::user();
        $skillName = trim((string)($_POST['skill_name'] ?? ''));
        if ($skillName !== '') {
            CvService::saveSkill((int)$user['id'], $skillName, (string)($_POST['level'] ?? 'intermedio'), (string)($_POST['category'] ?? 'tecnica'));
            flash('success', 'Competencia añadida.');
        }
        self::redirect('cv');
    }

    private static function cvSkillDelete(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('cv');
        verify_csrf();
        $user = Auth::user();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        CvService::deleteSkill($id, (int)$user['id']);
        flash('success', 'Competencia eliminada.');
        self::redirect('cv');
    }

    private static function cvLanguageSave(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('cv');
        verify_csrf();
        $user = Auth::user();
        $langName = trim((string)($_POST['language_name'] ?? ''));
        if ($langName !== '') {
            CvService::saveLanguage((int)$user['id'], $langName, (string)($_POST['proficiency'] ?? 'B2'));
            flash('success', 'Idioma añadido.');
        }
        self::redirect('cv');
    }

    private static function cvLanguageDelete(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('cv');
        verify_csrf();
        $user = Auth::user();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        CvService::deleteLanguage($id, (int)$user['id']);
        flash('success', 'Idioma eliminado.');
        self::redirect('cv');
    }

    // VIDEO CV
    private static function videoCvStore(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('video-cv');
        verify_csrf();
        $user = Auth::user();

        $data = [
            'title' => trim((string)($_POST['title'] ?? '')),
            'video_type' => trim((string)($_POST['video_type'] ?? 'youtube')),
            'video_url' => trim((string)($_POST['video_url'] ?? '')),
            'candidate_notes' => trim((string)($_POST['candidate_notes'] ?? '')),
        ];

        CvService::saveVideoCV((int)$user['id'], $data);
        flash('success', 'Video currículum registrado con éxito.');
        self::redirect('video-cv');
    }

    private static function videoCvFeedback(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('video-cv');
        verify_csrf();
        self::requireAdmin();
        $user = Auth::user();
        $vidId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $feedback = trim((string)($_POST['counselor_feedback'] ?? ''));

        if ($vidId > 0 && $feedback !== '') {
            CvService::addCounselorFeedbackToVideo($vidId, (int)$user['id'], $feedback);
            flash('success', 'Feedback guardado y notificado al candidato.');
        }
        self::redirect("video-cv?id={$vidId}");
    }

    // PLATAFORMAS
    private static function platformsForm(?int $id): void {
        $platform = null;
        $user = Auth::user();
        if ($id) {
            $platform = PlatformService::find($id, (int)$user['id']);
            if (!$platform) { http_response_code(404); exit('Plataforma no encontrada.'); }
        }
        require dirname(__DIR__) . '/templates/platforms/form.php';
        exit;
    }

    private static function platformsStore(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('platforms');
        verify_csrf();
        $user = Auth::user();
        $name = trim((string)($_POST['platform_name'] ?? ''));
        $url = trim((string)($_POST['website_url'] ?? ''));
        if ($name === '' || $url === '') {
            flash('error', __('fields_required'));
            self::redirect('platforms/create');
        }

        PlatformService::save((int)$user['id'], $_POST);
        flash('success', 'Plataforma de empleo añadida correctamente.');
        self::redirect('platforms');
    }

    private static function platformsUpdate(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('platforms');
        verify_csrf();
        $user = Auth::user();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        PlatformService::save((int)$user['id'], $_POST, $id);
        flash('success', 'Plataforma actualizada.');
        self::redirect('platforms');
    }

    private static function platformsDelete(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('platforms');
        verify_csrf();
        $user = Auth::user();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        PlatformService::delete($id, (int)$user['id']);
        flash('success', 'Plataforma eliminada.');
        self::redirect('platforms');
    }

    // CHAT
    private static function chatSend(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('chat');
        verify_csrf();
        $user = Auth::user();
        $convId = isset($_POST['conversation_id']) ? (int)$_POST['conversation_id'] : 0;
        $recipientId = isset($_POST['recipient_id']) ? (int)$_POST['recipient_id'] : 0;
        $message = trim((string)($_POST['message'] ?? ''));

        if ($convId <= 0 && $recipientId > 0) {
            $convId = ChatService::getOrCreateConversation((int)$user['id'], $recipientId);
        }

        if ($convId > 0 && $message !== '') {
            ChatService::sendMessage($convId, (int)$user['id'], $message);
        }

        self::redirect("chat?conversation_id={$convId}");
    }

    // AI COPILOT
    private static function aiRequest(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('ai/review');
        verify_csrf();
        self::requireAdmin();
        $orientador = Auth::user();
        $candidateId = isset($_POST['candidate_id']) ? (int)$_POST['candidate_id'] : 0;

        $db = \getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $candidateId]);
        $candidateUser = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$candidateUser) {
            flash('error', 'Candidato no encontrado.');
            self::redirect('counselor/candidates');
        }

        $rawCvText = CvService::extractTextFromCV($candidateId);
        $anonymized = AIService::anonymize($rawCvText, $candidateUser);
        $aiResult = AIService::analyzeCV($anonymized['clean_text'], 'General');

        $reviewId = AIService::createDraftReview(
            $candidateId,
            (int)$orientador['id'],
            $anonymized['clean_text'],
            $aiResult,
            $anonymized['stats']
        );

        flash('success', 'Análisis ético completado. Revisa y edita las sugerencias antes de aprobarlas.');
        self::redirect("ai/review?id={$reviewId}");
    }

    private static function aiApprove(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('ai/review');
        verify_csrf();
        self::requireAdmin();
        $orientador = Auth::user();
        $reviewId = isset($_POST['review_id']) ? (int)$_POST['review_id'] : 0;

        $strengths = array_values(array_filter(array_map('trim', explode("\n", (string)($_POST['strengths'] ?? '')))));
        $weaknesses = array_values(array_filter(array_map('trim', explode("\n", (string)($_POST['weaknesses'] ?? '')))));
        $keywords = array_values(array_filter(array_map('trim', explode(',', (string)($_POST['keywords'] ?? '')))));
        $score = (int)($_POST['score'] ?? 75);
        $notes = trim((string)($_POST['notes'] ?? ''));

        AIService::counselorApproveReview($reviewId, (int)$orientador['id'], $strengths, $weaknesses, $keywords, $score, $notes);

        flash('success', 'Informe validado y enviado al candidato con éxito.');
        self::redirect('counselor/candidates');
    }

    // ORIENTADOR NOTAS & TAREAS
    private static function counselorNotesSave(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('counselor/candidates');
        verify_csrf();
        self::requireAdmin();
        $orientador = Auth::user();
        $cid = (int)$_POST['candidato_id'];
        $title = trim((string)($_POST['title'] ?? ''));
        $content = trim((string)($_POST['content'] ?? ''));
        $isPrivate = !empty($_POST['is_private']);

        if ($title !== '' && $content !== '') {
            TaskNoteService::saveNote((int)$orientador['id'], $cid, $title, $content, $isPrivate);
            flash('success', 'Nota de mentoría guardada.');
        }
        self::redirect("counselor/candidate-detail?id={$cid}");
    }

    private static function counselorNotesDelete(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('counselor/candidates');
        verify_csrf();
        self::requireAdmin();
        $orientador = Auth::user();
        $id = (int)$_GET['id'];
        $cid = (int)$_GET['candidate_id'];
        TaskNoteService::deleteNote($id, (int)$orientador['id']);
        flash('success', 'Nota eliminada.');
        self::redirect("counselor/candidate-detail?id={$cid}");
    }

    private static function counselorTasksSave(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('counselor/candidates');
        verify_csrf();
        self::requireAdmin();
        $orientador = Auth::user();
        $cid = (int)$_POST['candidato_id'];
        $title = trim((string)($_POST['title'] ?? ''));
        $desc = trim((string)($_POST['description'] ?? ''));
        $due = self::parseDate((string)($_POST['due_date'] ?? ''));

        if ($title !== '') {
            TaskNoteService::saveTask((int)$orientador['id'], $cid, $title, $desc, $due);
            flash('success', 'Meta asignada al candidato.');
        }
        self::redirect("counselor/candidate-detail?id={$cid}");
    }

    private static function counselorTasksStatus(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('dashboard');
        verify_csrf();
        $user = Auth::user();
        $taskId = (int)$_GET['id'];
        $status = (string)($_POST['status'] ?? 'completed');
        $feedback = trim((string)($_POST['feedback'] ?? '')) ?: null;

        TaskNoteService::updateTaskStatus($taskId, (int)$user['id'], $status, $feedback);
        flash('success', 'Estado de la meta actualizado.');
        $back = !empty($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : base_url('dashboard');
        header('Location: ' . $back);
        exit;
    }

    private static function counselorTasksDelete(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('counselor/candidates');
        verify_csrf();
        self::requireAdmin();
        $orientador = Auth::user();
        $taskId = (int)$_GET['id'];
        $cid = (int)$_GET['candidate_id'];
        TaskNoteService::deleteTask($taskId, (int)$orientador['id']);
        flash('success', 'Meta eliminada.');
        self::redirect("counselor/candidate-detail?id={$cid}");
    }

    // NOTIFICACIONES
    private static function notificationsRead(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('notifications');
        verify_csrf();
        $user = Auth::user();
        $id = (int)$_GET['id'];
        NotificationService::markAsRead($id, (int)$user['id']);
        self::redirect('notifications');
    }

    private static function notificationsReadAll(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('notifications');
        verify_csrf();
        $user = Auth::user();
        NotificationService::markAllAsRead((int)$user['id']);
        flash('success', 'Todas las notificaciones marcadas como leídas.');
        self::redirect('notifications');
    }

    private static function notificationsGroupStore(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('notifications/groups');
        verify_csrf();
        self::requireAdmin();
        $user = Auth::user();
        $name = trim((string)($_POST['name'] ?? ''));
        $type = (string)($_POST['group_type'] ?? 'mixed');
        $members = $_POST['members'] ?? [];

        if ($name !== '') {
            $db = \getDB();
            $stmt = $db->prepare("INSERT INTO notification_groups (name, description, group_type, created_by, created_at) VALUES (:name, :desc, :type, :cby, NOW())");
            $stmt->execute([
                'name' => $name,
                'desc' => trim((string)($_POST['description'] ?? '')),
                'type' => $type,
                'cby' => $user['id']
            ]);
            $gid = (int)$db->lastInsertId();

            if (!empty($members) && is_array($members)) {
                $stmtM = $db->prepare("INSERT IGNORE INTO notification_group_members (group_id, user_id) VALUES (:gid, :uid)");
                foreach ($members as $uid) {
                    $stmtM->execute(['gid' => $gid, 'uid' => (int)$uid]);
                }
            }
            flash('success', 'Grupo de difusión creado correctamente.');
        }
        self::redirect('notifications/groups');
    }

    private static function notificationsGroupSend(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('notifications/groups');
        verify_csrf();
        self::requireAdmin();
        $user = Auth::user();
        $gid = (int)$_POST['group_id'];
        $title = trim((string)($_POST['title'] ?? ''));
        $msg = trim((string)($_POST['message'] ?? ''));

        if ($gid > 0 && $title !== '' && $msg !== '') {
            $count = NotificationService::notifyGroup($gid, (int)$user['id'], $title, $msg, 'group_broadcast');
            flash('success', "Mensaje enviado a {$count} miembros del grupo.");
        }
        self::redirect('notifications/groups');
    }

    // SPONSORS
    private static function sponsorsForm(?int $id): void {
        self::requireAdmin();
        $sponsor = null;
        if ($id) {
            $sponsor = SponsorService::find($id);
            if (!$sponsor) { http_response_code(404); exit('Patrocinador no encontrado.'); }
        }
        require dirname(__DIR__) . '/templates/sponsors/form.php';
        exit;
    }

    private static function sponsorsStore(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('sponsors');
        verify_csrf();
        self::requireAdmin();
        SponsorService::save($_POST);
        flash('success', 'Patrocinador añadido.');
        self::redirect('sponsors');
    }

    private static function sponsorsUpdate(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('sponsors');
        verify_csrf();
        self::requireAdmin();
        $id = (int)$_GET['id'];
        SponsorService::save($_POST, $id);
        flash('success', 'Patrocinador actualizado.');
        self::redirect('sponsors');
    }

    private static function sponsorsDelete(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('sponsors');
        verify_csrf();
        self::requireAdmin();
        $id = (int)$_GET['id'];
        SponsorService::delete($id);
        flash('success', 'Patrocinador eliminado.');
        self::redirect('sponsors');
    }

    // EXPORT / IMPORT / BACKUPS
    private static function exportJson(): void {
        $user = Auth::user();
        $userId = Auth::isAdmin() && isset($_GET['all']) ? null : (int)$user['id'];
        $data = ExportService::exportJSON($userId);

        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="tauler_export_' . date('Ymd_His') . '.json"');
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    private static function importJson(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('dashboard');
        verify_csrf();
        $user = Auth::user();

        if (!empty($_FILES['json_file']) && $_FILES['json_file']['error'] === UPLOAD_ERR_OK) {
            $raw = file_get_contents($_FILES['json_file']['tmp_name']);
            $parsed = json_decode($raw, true);
            if (is_array($parsed)) {
                try {
                    $res = ExportService::importJSON($parsed, (int)$user['id']);
                    flash('success', "Datos cargados con éxito ({$res['count']} registros importados).");
                } catch (\Throwable $e) {
                    flash('error', 'Error en importación: ' . $e->getMessage());
                }
            } else {
                flash('error', 'Archivo JSON no válido.');
            }
        }
        self::redirect('dashboard');
    }

    private static function exportCsv(): void {
        $type = (string)($_GET['type'] ?? 'jobs');
        $user = Auth::user();
        $userId = Auth::isAdmin() && isset($_GET['all']) ? null : (int)$user['id'];
        $csv = ExportService::exportCSV($type, $userId);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $type . '_export_' . date('Ymd_His') . '.csv"');
        echo $csv;
        exit;
    }

    private static function backupsCreate(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('backups');
        verify_csrf();
        self::requireAdmin();
        $filename = ExportService::createBackup();
        flash('success', "Copia de seguridad generada: {$filename}");
        self::redirect('backups');
    }

    private static function historyRestore(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('history');
        verify_csrf();
        $table = (string)($_POST['table'] ?? '');
        $id = (int)($_POST['id'] ?? 0);
        $allowed = ['job_applications', 'trainings', 'self_applications', 'appointments'];

        if (in_array($table, $allowed, true) && $id > 0) {
            $db = \getDB();
            $db->prepare("UPDATE {$table} SET is_archived = 0 WHERE id = :id")->execute(['id' => $id]);
            flash('success', 'Registro restaurado a la lista activa.');
        }
        self::redirect('history');
    }

    private static function historyDelete(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('history');
        verify_csrf();
        $table = (string)($_POST['table'] ?? '');
        $id = (int)($_POST['id'] ?? 0);
        $allowed = ['job_applications', 'trainings', 'self_applications', 'appointments'];

        if (in_array($table, $allowed, true) && $id > 0) {
            $db = \getDB();
            $db->prepare("DELETE FROM {$table} WHERE id = :id")->execute(['id' => $id]);
            flash('success', 'Registro eliminado permanentemente.');
        }
        self::redirect('history');
    }

    private static function dataReset(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('dashboard');
        verify_csrf();
        $user = Auth::user();
        $db = \getDB();

        $uid = (int)$user['id'];
        $db->prepare("DELETE FROM job_applications WHERE user_id = :uid")->execute(['uid' => $uid]);
        $db->prepare("DELETE FROM trainings WHERE user_id = :uid")->execute(['uid' => $uid]);
        $db->prepare("DELETE FROM self_applications WHERE user_id = :uid")->execute(['uid' => $uid]);
        $db->prepare("DELETE FROM appointments WHERE user_id = :uid")->execute(['uid' => $uid]);

        flash('success', 'Tus datos de ofertas, formaciones, citas y autocandidaturas se han reiniciado.');
        self::redirect('dashboard');
    }

    // PRIVACIDAD
    private static function privacyErasure(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('privacy');
        verify_csrf();
        $user = Auth::user();

        if (Auth::isSuperAdmin()) {
            flash('error', 'El superadministrador no puede eliminarse con este método.');
            self::redirect('privacy');
        }

        $ok = AIService::executeRightToErasure((int)$user['id']);
        if ($ok) {
            Auth::logout();
            self::redirect('login');
        } else {
            flash('error', 'Ocurrió un error al procesar la solicitud de supresión.');
            self::redirect('privacy');
        }
    }

    // ADMIN
    private static function adminLanguages(): void {
        self::requireAdmin();
        $languages = I18n::getAllLanguages();
        $defaultLang = (string)\setting('default_language', 'es');
        $availableLanguages = (string)\setting('available_languages', '');
        $availableCodes = array_filter(array_map('trim', explode(',', $availableLanguages)));
        require dirname(__DIR__) . '/templates/admin/languages.php';
        exit;
    }

    private static function adminLanguagesSave(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('admin/settings/languages');
        verify_csrf();
        self::requireAdmin();
        $activeCodes = $_POST['active_languages'] ?? [];
        $defaultLang = trim((string)($_POST['default_language'] ?? 'es'));
        if (empty($activeCodes) || !is_array($activeCodes)) {
            flash('error', 'Debes seleccionar al menos un idioma activo.');
            self::redirect('admin/settings/languages');
        }

        $db = \getDB();
        $db->exec("UPDATE languages SET is_active = 0");
        $stmt = $db->prepare("UPDATE languages SET is_active = 1 WHERE code = :code");
        foreach ($activeCodes as $code) {
            $stmt->execute(['code' => $code]);
        }

        \setting('available_languages', implode(',', $activeCodes));
        \setting('default_language', $defaultLang);

        flash('success', __('admin_languages_saved'));
        self::redirect('admin/settings/languages');
    }

    private static function adminOrganization(): void {
        self::requireAdmin();
        $settings = Organization::getAll();
        require dirname(__DIR__) . '/templates/admin/organization.php';
        exit;
    }

    private static function adminOrganizationSave(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('admin/organization');
        verify_csrf();
        self::requireAdmin();

        $keys = [
            'org_name', 'org_primary_color', 'org_secondary_color', 'org_accent_color',
            'org_logo_url', 'org_favicon_url',
            'legal_holder_name', 'legal_holder_nif', 'legal_holder_address', 'legal_holder_email', 'legal_dpo_email',
        ];
        foreach ($keys as $k) {
            Organization::set($k, trim((string)($_POST[$k] ?? '')));
        }
        flash('success', 'Configuración de organización guardada.');
        self::redirect('admin/organization');
    }

    private static function adminOptions(): void {
        self::requireAdmin();
        $listKey = trim((string)($_GET['list'] ?? 'job_status'));
        $definitions = option_list_definitions();
        if (!isset($definitions[$listKey])) {
            $listKey = 'job_status';
        }
        $options = option_rows($listKey, false);
        require dirname(__DIR__) . '/templates/admin/options/index.php';
        exit;
    }

    private static function adminOptionsForm(?int $id): void {
        self::requireAdmin();
        $option = null;
        $listKey = trim((string)($_GET['list'] ?? 'job_status'));
        if ($id) {
            $option = self::getRecord('option_lists', $id);
            if ($option) $listKey = $option['list_key'];
        }
        require dirname(__DIR__) . '/templates/admin/options/form.php';
        exit;
    }

    private static function adminOptionsStore(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('admin/options');
        verify_csrf();
        self::requireAdmin();

        $listKey = trim((string)($_POST['list_key'] ?? ''));
        $code = trim((string)($_POST['code'] ?? ''));
        $labelEs = trim((string)($_POST['label_es'] ?? ''));

        if ($listKey === '' || $code === '' || $labelEs === '') {
            flash('error', __('fields_required'));
            self::redirect("admin/options/create?list={$listKey}");
        }

        $db = \getDB();
        $stmt = $db->prepare("
            INSERT INTO option_lists (list_key, code, label_es, label_ca, label_eu, label_gl, label_en, sort_order, is_active, is_system, created_at, updated_at)
            VALUES (:lkey, :code, :es, :ca, :eu, :gl, :en, :sort, 1, 0, NOW(), NOW())
        ");
        $stmt->execute([
            'lkey' => $listKey,
            'code' => $code,
            'es' => $labelEs,
            'ca' => trim((string)($_POST['label_ca'] ?? '')) ?: null,
            'eu' => trim((string)($_POST['label_eu'] ?? '')) ?: null,
            'gl' => trim((string)($_POST['label_gl'] ?? '')) ?: null,
            'en' => trim((string)($_POST['label_en'] ?? '')) ?: null,
            'sort' => (int)($_POST['sort_order'] ?? 0),
        ]);

        flash('success', 'Opción añadida correctamente.');
        self::redirect("admin/options?list={$listKey}");
    }

    private static function adminOptionsUpdate(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('admin/options');
        verify_csrf();
        self::requireAdmin();
        $id = (int)$_GET['id'];
        $opt = self::getRecord('option_lists', $id);
        if (!$opt) { http_response_code(404); exit('Opción no encontrada.'); }

        $labelEs = trim((string)($_POST['label_es'] ?? ''));
        if ($labelEs === '') {
            flash('error', __('fields_required'));
            self::redirect("admin/options/edit?id={$id}");
        }

        $db = \getDB();
        $stmt = $db->prepare("
            UPDATE option_lists SET
                label_es = :es, label_ca = :ca, label_eu = :eu, label_gl = :gl, label_en = :en,
                sort_order = :sort, updated_at = NOW()
            WHERE id = :id
        ");
        $stmt->execute([
            'es' => $labelEs,
            'ca' => trim((string)($_POST['label_ca'] ?? '')) ?: null,
            'eu' => trim((string)($_POST['label_eu'] ?? '')) ?: null,
            'gl' => trim((string)($_POST['label_gl'] ?? '')) ?: null,
            'en' => trim((string)($_POST['label_en'] ?? '')) ?: null,
            'sort' => (int)($_POST['sort_order'] ?? 0),
            'id' => $id,
        ]);

        flash('success', 'Opción actualizada.');
        self::redirect("admin/options?list={$opt['list_key']}");
    }

    private static function adminOptionsToggle(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') self::redirect('admin/options');
        verify_csrf();
        self::requireAdmin();
        $id = (int)$_GET['id'];
        $opt = self::getRecord('option_lists', $id);
        if ($opt) {
            $newVal = (int)$opt['is_active'] === 1 ? 0 : 1;
            $db = \getDB();
            $db->prepare("UPDATE option_lists SET is_active = :v WHERE id = :id")->execute(['v' => $newVal, 'id' => $id]);
            flash('success', 'Estado de la opción modificado.');
            self::redirect("admin/options?list={$opt['list_key']}");
        }
        self::redirect('admin/options');
    }
}