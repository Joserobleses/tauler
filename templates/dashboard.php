<?php
declare(strict_types=1);
use App\Auth;
use App\TaskNoteService;
use App\CalendarService;
use App\SponsorService;

$pageTitle = __('dashboard_title');
require __DIR__ . '/partials/header.php';

$db = getDB();
$user = Auth::user();
$isAdmin = Auth::isAdmin();

$counts = ['jobs' => 0, 'trainings' => 0, 'self_apps' => 0, 'tasks' => 0];
try {
    if ($isAdmin) {
        $counts['jobs'] = (int)$db->query("SELECT COUNT(*) FROM job_applications WHERE is_archived = 0")->fetchColumn();
        $counts['trainings'] = (int)$db->query("SELECT COUNT(*) FROM trainings WHERE is_archived = 0")->fetchColumn();
        $counts['self_apps'] = (int)$db->query("SELECT COUNT(*) FROM self_applications WHERE is_archived = 0")->fetchColumn();
        $counts['tasks'] = (int)$db->query("SELECT COUNT(*) FROM counselor_tasks WHERE status != 'completed'")->fetchColumn();
    } else {
        $stmt = $db->prepare("SELECT COUNT(*) FROM job_applications WHERE is_archived = 0 AND user_id = :u");
        $stmt->execute(['u' => $user['id']]); $counts['jobs'] = (int)$stmt->fetchColumn();
        
        $stmt = $db->prepare("SELECT COUNT(*) FROM trainings WHERE is_archived = 0 AND user_id = :u");
        $stmt->execute(['u' => $user['id']]); $counts['trainings'] = (int)$stmt->fetchColumn();
        
        $stmt = $db->prepare("SELECT COUNT(*) FROM self_applications WHERE is_archived = 0 AND user_id = :u");
        $stmt->execute(['u' => $user['id']]); $counts['self_apps'] = (int)$stmt->fetchColumn();

        $stmt = $db->prepare("SELECT COUNT(*) FROM counselor_tasks WHERE candidato_id = :u AND status != 'completed'");
        $stmt->execute(['u' => $user['id']]); $counts['tasks'] = (int)$stmt->fetchColumn();
    }
} catch (\Throwable $e) {}

$upcomingAppointments = CalendarService::getUpcomingAppointments($isAdmin ? null : (int)$user['id'], 4);
$myTasks = !$isAdmin ? TaskNoteService::getTasksForCandidate((int)$user['id']) : [];
$sponsors = SponsorService::listActive();
?>

<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.75rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 style="margin-bottom: .3rem;"><?= e($pageTitle) ?></h1>
        <p style="color: var(--muted); font-size: .9rem;"><?= e(__('dashboard_welcome')) ?>, <strong style="color: var(--text); font-weight: 600;"><?= e($user['name']) ?></strong> · <?= e($isAdmin ? __('page_role_admin') : __('page_role_candidate')) ?></p>
    </div>

    <div class="toolbar" style="margin-bottom: 0;">
        <a href="<?= base_url('cv/view') ?>" target="_blank" class="button button-secondary">
            <?= app_icon('eye') ?> <?= e(__('cv_view')) ?>
        </a>
        <a href="<?= base_url('jobs/create') ?>" class="button">
            <?= app_icon('plus') ?> <?= e(__('jobs_new')) ?>
        </a>
    </div>
</div>

<!-- TARJETAS DE RESUMEN METRICO -->
<div class="stat-grid">
    <a class="stat-card" href="<?= base_url('jobs') ?>">
        <span class="stat-label"><?= app_icon('briefcase') ?> <?= e(__('menu_candidates')) ?></span>
        <strong class="stat-value"><?= (int)$counts['jobs'] ?></strong>
        <span class="stat-note"><?= e(__('menu_candidates')) ?> →</span>
    </a>

    <a class="stat-card" href="<?= base_url('trainings') ?>">
        <span class="stat-label"><?= app_icon('graduation') ?> <?= e(__('menu_training')) ?></span>
        <strong class="stat-value"><?= (int)$counts['trainings'] ?></strong>
        <span class="stat-note"><?= e(__('menu_training')) ?> →</span>
    </a>

    <a class="stat-card" href="<?= base_url('self-applications') ?>">
        <span class="stat-label"><?= app_icon('send') ?> <?= e(__('menu_self_applications')) ?></span>
        <strong class="stat-value"><?= (int)$counts['self_apps'] ?></strong>
        <span class="stat-note"><?= e(__('menu_self_applications')) ?> →</span>
    </a>

    <a class="stat-card" href="<?= $isAdmin ? base_url('counselor/candidates') : '#tasksSection' ?>">
        <span class="stat-label"><?= app_icon('target') ?> <?= e(__('tasks_title')) ?></span>
        <strong class="stat-value"><?= (int)$counts['tasks'] ?></strong>
        <span class="stat-note"><?= e(__('tasks_title')) ?> →</span>
    </a>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(380px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    
    <!-- METAS Y RETOS SEMANALES (ESPACIO CANDIDATO) -->
    <?php if (!$isAdmin): ?>
    <section class="card" id="tasksSection">
        <h2 style="font-size: 1.15rem; margin-bottom: 1rem; display: flex; align-items: center; justify-content: space-between; gap: .5rem;">
            <span style="display:inline-flex; align-items:center; gap:.5rem;"><?= app_icon('target') ?> <?= e(__('tasks_title')) ?></span>
            <span class="badge badge-info"><?= count(array_filter($myTasks, fn($t) => $t['status'] !== 'completed')) ?> <?= e(__('tasks_pending')) ?></span>
        </h2>
        
        <?php if (empty($myTasks)): ?>
            <p style="color: var(--muted); font-size: .9rem;">No tienes retos asignados en este momento. Tu orientador te propondrá metas para impulsar tu búsqueda laboral.</p>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: .75rem;">
                <?php foreach (array_slice($myTasks, 0, 4) as $task): ?>
                    <div style="padding: .75rem; border: 1px solid var(--border); border-radius: var(--radius); background: var(--surface-2);">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: .5rem;">
                            <div>
                                <strong style="font-size: .95rem; text-decoration: <?= $task['status'] === 'completed' ? 'line-through' : 'none' ?>;">
                                    <?= e($task['title']) ?>
                                </strong>
                                <?php if (!empty($task['description'])): ?>
                                    <p style="font-size: .85rem; color: var(--muted); margin-top: .2rem;"><?= e($task['description']) ?></p>
                                <?php endif; ?>
                                <?php if (!empty($task['due_date'])): ?>
                                    <p style="font-size: .8rem; color: var(--warning); margin-top: .2rem; display:flex; align-items:center; gap:.3rem;"><?= app_icon('clock') ?> <?= e(__('tasks_due')) ?>: <?= e(format_date($task['due_date'])) ?></p>
                                <?php endif; ?>
                            </div>
                            
                            <?php if ($task['status'] !== 'completed'): ?>
                                <form action="<?= base_url('counselor/tasks/status?id=' . $task['id']) ?>" method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="button button-sm" style="font-size:.75rem; padding:.25rem .5rem;" title="<?= e(__('tasks_mark_complete')) ?>">
                                        <?= app_icon('check') ?>
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="badge badge-success"><?= e(__('tasks_completed')) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
    <?php endif; ?>

    <!-- AGENDA & CITAS PRÓXIMAS -->
    <section class="card">
        <h2 style="font-size: 1.15rem; margin-bottom: 1rem; display: flex; align-items: center; justify-content: space-between; gap: .5rem;">
            <span style="display:inline-flex; align-items:center; gap:.5rem;"><?= app_icon('calendar') ?> <?= e(__('agenda_upcoming')) ?></span>
            <a href="<?= base_url('appointments/create') ?>" class="button button-sm"><?= app_icon('plus') ?> <?= e(__('agenda_new')) ?></a>
        </h2>

        <?php if (empty($upcomingAppointments)): ?>
            <p style="color: var(--muted); font-size: .9rem;"><?= e(__('agenda_empty')) ?></p>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: .75rem;">
                <?php foreach ($upcomingAppointments as $a): ?>
                    <div style="padding: .75rem; border: 1px solid var(--border); border-radius: var(--radius); background: var(--surface-2);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: .25rem;">
                            <strong><?= e(format_date($a['appointment_date'])) ?> <?= e($a['appointment_time'] ? substr($a['appointment_time'], 0, 5) : '') ?></strong>
                            <?php if (!empty($a['meeting_room_id'])): ?>
                                <a href="<?= base_url('meet/room?room=' . urlencode($a['meeting_room_id'])) ?>" class="badge badge-info" style="text-decoration:none;" target="_blank">
                                    <?= app_icon('video') ?> <?= e(__('meet_join')) ?>
                                </a>
                            <?php endif; ?>
                        </div>
                        <div style="color: var(--text); font-weight: 500; font-size: .9rem;"><?= e($a['title']) ?></div>
                        <?php if (!empty($a['location'])): ?>
                            <div style="color: var(--muted); font-size: .8rem; margin-top: 2px; display:flex; align-items:center; gap:.3rem;"><?= app_icon('pin') ?> <?= e($a['location']) ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <p style="margin-top: 1rem; font-size: .875rem;">
            <a href="<?= base_url('calendar') ?>"><?= e(__('menu_agenda')) ?> →</a>
        </p>
    </section>

    <!-- ACCESO A CARGAR / IMPORTAR DATOS JSON -->
    <section class="card">
        <h2 style="font-size: 1.15rem; margin-bottom: 1rem; display:flex; align-items:center; gap:.5rem;"><?= app_icon('layers') ?> <?= e(__('btn_import_json')) ?> / <?= e(__('btn_export_json')) ?></h2>
        <p style="font-size: .875rem; color: var(--muted); margin-bottom: 1rem;">
            Copia de seguridad instantánea en formato JSON o importación de datos guardados previamente.
        </p>
        
        <form action="<?= base_url('import/json') ?>" method="post" enctype="multipart/form-data" style="margin-bottom: 1rem;">
            <?= csrf_field() ?>
            <div class="dropzone" style="padding: 1rem; margin-bottom: .5rem;">
                <div class="dropzone-icon" style="margin-bottom: .35rem; color: var(--muted);"><?= app_icon('folder') ?></div>
                <div class="dropzone-text" style="font-size: .85rem;">Arrastra aquí tu archivo <strong>.json</strong> o haz clic para seleccionarlo</div>
                <input type="file" name="json_file" accept=".json,application/json" aria-label="<?= e(__('import_json_file_aria')) ?>" required>
                <div class="dropzone-filename"></div>
            </div>
            <button type="submit" class="button button-sm button-secondary" style="width: 100%;">Cargar Archivo JSON</button>
        </form>

        <div style="display: flex; gap: .5rem; flex-wrap: wrap;">
            <a href="<?= base_url('export/json') ?>" class="button button-sm"><?= app_icon('download') ?> <?= e(__('btn_export_json')) ?></a>
            <a href="<?= base_url('backups') ?>" class="button button-sm button-secondary"><?= app_icon('archive') ?> <?= e(__('menu_backups')) ?></a>
        </div>
    </section>
</div>

<!-- BANNER DE PATROCINADORES / ENTIDADES COLABORADORAS -->
<?php if (!empty($sponsors)): ?>
<section style="margin-top: 2rem; padding: 1.5rem; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius);">
    <h2 style="font-size: .9rem; text-transform: uppercase; letter-spacing: .05em; color: var(--muted); text-align: center; margin-bottom: 1.25rem;">
        <?= e(__('sponsors_title')) ?>
    </h2>
    <div style="display: flex; justify-content: center; align-items: center; gap: 2.5rem; flex-wrap: wrap;">
        <?php foreach ($sponsors as $sp): ?>
            <a href="<?= e($sp['website_url'] ?: '#') ?>" target="_blank" rel="noopener noreferrer" style="display: flex; align-items: center; gap: .5rem; text-decoration: none; color: var(--text); font-weight: 600; opacity: 0.85; transition: opacity .2s;" title="<?= e($sp['description'] ?? $sp['name']) ?>">
                <?php if (!empty($sp['logo_url'])): ?>
                    <img src="<?= e($sp['logo_url']) ?>" alt="<?= e($sp['name']) ?>" style="max-height: 40px; max-width: 120px; object-fit: contain;">
                <?php else: ?>
                    <span style="padding: .4rem .8rem; background: var(--bg-alt); border: 1px solid var(--border); border-radius: var(--radius-sm); font-size: .875rem; display:inline-flex; align-items:center; gap:.35rem;"><?= app_icon('building') ?> <?= e($sp['name']) ?></span>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/partials/footer.php'; ?>