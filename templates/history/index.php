<?php
declare(strict_types=1);

use App\Auth;

$pageTitle = __('menu_history') . ' - Papelera y Registros Archivados';
require dirname(__DIR__) . '/partials/header.php';

$db = \getDB();
$user = Auth::user();
$isAdmin = Auth::isAdmin();

$tab = $_GET['tab'] ?? 'jobs';
$allowedTabs = ['jobs', 'trainings', 'self_apps', 'appointments'];
if (!in_array($tab, $allowedTabs, true)) {
    $tab = 'jobs';
}

$userFilter = $isAdmin ? (int)($_GET['user_id'] ?? 0) : (int)$user['id'];

// Get users list for admin filter
$users = [];
if ($isAdmin) {
    $users = $db->query("SELECT id, name, email FROM users WHERE role_id = 3 ORDER BY name ASC")->fetchAll();
}

// Fetch counts for badges
$counts = [];
$uidWhere = $isAdmin && $userFilter === 0 ? '' : ' AND user_id = :uid';
$countParams = ($isAdmin && $userFilter === 0) ? [] : ['uid' => $userFilter];

$tablesMap = [
    'jobs' => 'job_applications',
    'trainings' => 'trainings',
    'self_apps' => 'self_applications',
    'appointments' => 'appointments'
];

foreach ($tablesMap as $key => $tableName) {
    $stmt = $db->prepare("SELECT COUNT(*) FROM {$tableName} WHERE is_archived = 1 {$uidWhere}");
    $stmt->execute($countParams);
    $counts[$key] = (int)$stmt->fetchColumn();
}

// Fetch active tab items
$items = [];
$currentTable = $tablesMap[$tab];
$sql = "SELECT t.*, u.name as user_name FROM {$currentTable} t LEFT JOIN users u ON u.id = t.user_id WHERE t.is_archived = 1 {$uidWhere} ORDER BY t.id DESC";
$stmt = $db->prepare($sql);
$stmt->execute($countParams);
$items = $stmt->fetchAll();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: .75rem;">
    <div>
        <h1 style="font-size: 1.5rem; margin-bottom: .25rem;">🗂️ <?= e(__('menu_history')) ?></h1>
        <p style="color: var(--muted); font-size: .875rem;">
            Consulta, restaura o elimina definitivament els elements arxivats a la paperera.
        </p>
    </div>

    <?php if ($isAdmin): ?>
        <form method="GET" action="<?= base_url('history') ?>" style="display: flex; gap: .5rem; align-items: center; flex-wrap: wrap;">
            <input type="hidden" name="tab" value="<?= e($tab) ?>">
            <label for="filter_user" style="margin: 0; font-size: .85rem;">Filtrar usuari:</label>
            <select id="filter_user" name="user_id" data-autosubmit style="width: auto; padding: .35rem .65rem; font-size: .85rem;">
                <option value="0">— Tots els usuaris —</option>
                <?php foreach ($users as $u): ?>
                    <option value="<?= (int)$u['id'] ?>" <?= $userFilter === (int)$u['id'] ? 'selected' : '' ?>>
                        <?= e($u['name']) ?> (<?= e($u['email']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    <?php endif; ?>
</div>

<!-- TABS RESPONSIVE (Scroll horitzontal suau sense trencar l'amplada) -->
<div style="display: flex; gap: .4rem; border-bottom: 2px solid var(--border); margin-bottom: 1.25rem; overflow-x: auto; -webkit-overflow-scrolling: touch; padding-bottom: 2px; white-space: nowrap;">
    <a href="<?= base_url('history?tab=jobs' . ($isAdmin && $userFilter ? '&user_id=' . $userFilter : '')) ?>"
       class="button <?= $tab === 'jobs' ? '' : 'button-secondary' ?>" style="border-radius: var(--radius-sm) var(--radius-sm) 0 0; padding: .45rem .85rem; font-size: .85rem; flex-shrink: 0;">
        💼 <?= e(__('calendar_event_job')) ?>s (<?= $counts['jobs'] ?>)
    </a>
    <a href="<?= base_url('history?tab=trainings' . ($isAdmin && $userFilter ? '&user_id=' . $userFilter : '')) ?>"
       class="button <?= $tab === 'trainings' ? '' : 'button-secondary' ?>" style="border-radius: var(--radius-sm) var(--radius-sm) 0 0; padding: .45rem .85rem; font-size: .85rem; flex-shrink: 0;">
        🎓 <?= e(__('calendar_event_training')) ?> (<?= $counts['trainings'] ?>)
    </a>
    <a href="<?= base_url('history?tab=self_apps' . ($isAdmin && $userFilter ? '&user_id=' . $userFilter : '')) ?>"
       class="button <?= $tab === 'self_apps' ? '' : 'button-secondary' ?>" style="border-radius: var(--radius-sm) var(--radius-sm) 0 0; padding: .45rem .85rem; font-size: .85rem; flex-shrink: 0;">
        📨 <?= e(__('calendar_event_self')) ?>s (<?= $counts['self_apps'] ?>)
    </a>
    <a href="<?= base_url('history?tab=appointments' . ($isAdmin && $userFilter ? '&user_id=' . $userFilter : '')) ?>"
       class="button <?= $tab === 'appointments' ? '' : 'button-secondary' ?>" style="border-radius: var(--radius-sm) var(--radius-sm) 0 0; padding: .45rem .85rem; font-size: .85rem; flex-shrink: 0;">
        📅 <?= e(__('calendar_event_appointment')) ?>s (<?= $counts['appointments'] ?>)
    </a>
</div>

<?php if (empty($items)): ?>
    <div class="card" style="text-align: center; padding: 3rem 1.5rem; color: var(--muted);">
        <div style="font-size: 2.5rem; margin-bottom: .75rem;">🗑️</div>
        <h3 style="font-size: 1.15rem; color: var(--text);">No hi ha elements arxivats en aquesta secció</h3>
        <p style="font-size: .85rem; margin-top: .35rem;">Els registres que arxivis des de les seves respectives seccions apareixeran aquí.</p>
    </div>
<?php else: ?>
    <div class="table-responsive" style="max-width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
        <table style="min-width: 600px; width: 100%;">
            <thead>
                <tr>
                    <th style="width: 50px;">ID</th>
                    <?php if ($isAdmin): ?>
                        <th>Usuari</th>
                    <?php endif; ?>
                    <th>Títol / Detall</th>
                    <th>Entitat / Lloc</th>
                    <th>Data</th>
                    <th>Estat</th>
                    <th style="text-align: right;">Accions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td style="color: var(--muted); font-size: .8rem;">#<?= (int)$item['id'] ?></td>
                        <?php if ($isAdmin): ?>
                            <td style="font-weight: 600;"><?= e($item['user_name'] ?? '—') ?></td>
                        <?php endif; ?>

                        <td>
                            <strong>
                                <?php if ($tab === 'jobs'): ?>
                                    <?= e($item['position']) ?>
                                <?php elseif ($tab === 'trainings'): ?>
                                    <?= e($item['course_name']) ?>
                                <?php elseif ($tab === 'self_apps'): ?>
                                    <?= e($item['position_area']) ?>
                                <?php elseif ($tab === 'appointments'): ?>
                                    <?= e($item['title']) ?>
                                <?php endif; ?>
                            </strong>
                        </td>

                        <td style="color: var(--muted);">
                            <?php if ($tab === 'jobs'): ?>
                                <?= e($item['company']) ?>
                            <?php elseif ($tab === 'trainings'): ?>
                                <?= e($item['organism'] ?? '—') ?>
                            <?php elseif ($tab === 'self_apps'): ?>
                                <?= e($item['company']) ?>
                            <?php elseif ($tab === 'appointments'): ?>
                                <?= e($item['location'] ?: ($item['meeting_url'] ? 'Videotrucada' : '—')) ?>
                            <?php endif; ?>
                        </td>

                        <td style="white-space: nowrap; font-size: .85rem;">
                            <?php if ($tab === 'jobs'): ?>
                                <?= e($item['application_date'] ?? '—') ?>
                            <?php elseif ($tab === 'trainings'): ?>
                                <?= e($item['start_date'] ?? '—') ?>
                            <?php elseif ($tab === 'self_apps'): ?>
                                <?= e($item['submission_date'] ?? '—') ?>
                            <?php elseif ($tab === 'appointments'): ?>
                                <?= e($item['appointment_date']) ?> <?= e($item['appointment_time'] ?? '') ?>
                            <?php endif; ?>
                        </td>

                        <td>
                            <span class="badge badge-warning">Arxivat</span>
                        </td>

                        <td style="text-align: right; white-space: nowrap;">
                            <!-- Restaurar -->
                            <form action="<?= base_url('history/restore') ?>" method="POST" style="display: inline-block; margin-right: .25rem;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="table" value="<?= e($currentTable) ?>">
                                <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                                <button type="submit" class="button button-secondary button-sm" title="Restaurar a la llista activa">
                                    🔄 Restaurar
                                </button>
                            </form>

                            <!-- Eliminar Permanent -->
                            <form action="<?= base_url('history/delete') ?>" method="POST" style="display: inline-block;" data-confirm="<?= e(__('confirm_delete_history')) ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="table" value="<?= e($currentTable) ?>">
                                <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                                <button type="submit" class="button button-danger button-sm" title="Eliminar definitivament">
                                    🗑️ Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
