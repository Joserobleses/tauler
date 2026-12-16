<?php
declare(strict_types=1);

use App\Auth;
use App\NotificationService;

$pageTitle = __('menu_counselor_activity');
require dirname(__DIR__) . '/partials/header.php';

$candFilter = !empty($_GET['candidate_id']) ? (int)$_GET['candidate_id'] : null;
$typeFilter = !empty($_GET['action_type']) ? (string)$_GET['action_type'] : null;
$fromDate = !empty($_GET['from_date']) ? (string)$_GET['from_date'] : null;
$toDate = !empty($_GET['to_date']) ? (string)$_GET['to_date'] : null;

$activities = NotificationService::getAdminFilteredActivity($candFilter, $typeFilter, $fromDate, $toDate, 100);

$db = getDB();
$candidates = $db->query("SELECT id, name FROM users WHERE role_id = (SELECT id FROM roles WHERE name = 'candidato') ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 style="margin-bottom: .25rem;"><?= e($pageTitle) ?></h1>
        <p style="color: var(--muted);">Seguimiento exhaustivo de cada acción, actualización de CV, ofertas agregadas y documentos de los candidatos.</p>
    </div>
    <div>
        <a href="<?= base_url('counselor/candidates') ?>" class="button button-secondary">← Volver a Candidatos</a>
    </div>
</div>

<!-- FILTROS DE AUDITORÍA -->
<form method="get" action="<?= base_url('counselor/activity') ?>" class="card" style="padding: 1rem; margin-bottom: 1.5rem;">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; align-items: flex-end;">
        <div>
            <label for="candidate_id">Candidato</label>
            <select id="candidate_id" name="candidate_id">
                <option value="">-- Todos los candidatos --</option>
                <?php foreach ($candidates as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $candFilter === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="action_type">Tipo de Acción</label>
            <select id="action_type" name="action_type">
                <option value="">-- Todas las acciones --</option>
                <option value="job_create" <?= $typeFilter === 'job_create' ? 'selected' : '' ?>>Nueva Candidatura</option>
                <option value="cv_update" <?= $typeFilter === 'cv_update' ? 'selected' : '' ?>>Actualización CV</option>
                <option value="video_cv" <?= $typeFilter === 'video_cv' ? 'selected' : '' ?>>Nuevo Video CV</option>
                <option value="task_completed" <?= $typeFilter === 'task_completed' ? 'selected' : '' ?>>Meta Completada</option>
            </select>
        </div>

        <div>
            <label for="from_date">Desde</label>
            <input type="date" id="from_date" name="from_date" value="<?= e($fromDate ?? '') ?>">
        </div>

        <div>
            <label for="to_date">Hasta</label>
            <input type="date" id="to_date" name="to_date" value="<?= e($toDate ?? '') ?>">
        </div>

        <div style="display: flex; gap: .5rem;">
            <button type="submit" class="button" style="width: 100%;">Filtrar</button>
            <a href="<?= base_url('counselor/activity') ?>" class="button button-secondary">Limpiar</a>
        </div>
    </div>
</form>

<!-- TABLA DE ACTIVIDADES -->
<section class="card">
    <?php if (empty($activities)): ?>
        <p style="color: var(--muted); font-size: .9rem;">No se encontraron acciones con los filtros seleccionados.</p>
    <?php else: ?>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Fecha y Hora</th>
                        <th>Candidato</th>
                        <th>Tipo de Evento</th>
                        <th>Título del Evento</th>
                        <th>Detalles / Mensaje</th>
                        <th>Acción Rápida</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($activities as $act): ?>
                        <tr>
                            <td style="font-size: .85rem;"><?= e(format_datetime($act['created_at'])) ?></td>
                            <td>
                                <strong><a href="<?= base_url('counselor/candidate-detail?id=' . $act['sender_id']) ?>"><?= e($act['candidate_name']) ?></a></strong>
                                <div style="font-size: .75rem; color: var(--muted);"><?= e($act['candidate_email']) ?></div>
                            </td>
                            <td><span class="badge badge-info"><?= e($act['action_type']) ?></span></td>
                            <td style="font-weight: 600; font-size: .9rem;"><?= e($act['title']) ?></td>
                            <td style="font-size: .875rem; color: #475569;"><?= e($act['message']) ?></td>
                            <td>
                                <a href="<?= base_url('counselor/candidate-detail?id=' . $act['sender_id']) ?>" class="button button-sm button-secondary">
                                    Ver Ficha →
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
