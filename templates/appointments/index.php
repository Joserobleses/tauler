<?php
declare(strict_types=1);

use App\Auth;
use App\CalendarService;

$pageTitle = __('agenda_title');
require dirname(__DIR__) . '/partials/header.php';

$user = Auth::user();
$userId = Auth::isAdmin() ? null : (int)$user['id'];

$tab = $_GET['tab'] ?? 'upcoming';
$db = getDB();

// Obtener todas las citas activas ordenadas
$where = ['a.is_archived = 0'];
$params = [];
if ($userId !== null) {
    $where[] = 'a.user_id = :uid';
    $params['uid'] = $userId;
}

$today = date('Y-m-d');
if ($tab === 'past') {
    $where[] = 'a.appointment_date < :today';
    $params['today'] = $today;
    $order = 'a.appointment_date DESC, a.appointment_time DESC';
} else {
    $where[] = 'a.appointment_date >= :today';
    $params['today'] = $today;
    $order = 'a.appointment_date ASC, a.appointment_time ASC';
}

$sql = "
    SELECT a.*, u.name AS user_name
    FROM appointments a
    LEFT JOIN users u ON u.id = a.user_id
    WHERE " . implode(' AND ', $where) . "
    ORDER BY {$order}
";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$appointments = $stmt->fetchAll();

// Contadores de estadísticas
$countUpcomingStmt = $db->prepare("SELECT COUNT(*) FROM appointments WHERE is_archived = 0 AND appointment_date >= :today " . ($userId ? "AND user_id = :uid" : ""));
$countUpcomingParams = ['today' => $today];
if ($userId) $countUpcomingParams['uid'] = $userId;
$countUpcomingStmt->execute($countUpcomingParams);
$totalUpcoming = (int)$countUpcomingStmt->fetchColumn();

$countPastStmt = $db->prepare("SELECT COUNT(*) FROM appointments WHERE is_archived = 0 AND appointment_date < :today " . ($userId ? "AND user_id = :uid" : ""));
$countPastParams = ['today' => $today];
if ($userId) $countPastParams['uid'] = $userId;
$countPastStmt->execute($countPastParams);
$totalPast = (int)$countPastStmt->fetchColumn();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: .75rem;">
    <div>
        <h1 style="font-size: 1.6rem; margin-bottom: .25rem;">📋 <?= e(__('agenda_title')) ?></h1>
        <p style="color: var(--muted); font-size: .9rem;">Gestiona i consulta les teves sessions d'orientació, entrevistes i reunions.</p>
    </div>

    <div style="display: flex; gap: .5rem; align-items: center; flex-wrap: wrap;">
        <div style="display: flex; background: #e2e8f0; border-radius: var(--radius-sm); padding: 2px;">
            <a href="<?= base_url('calendar') ?>" class="button button-sm" style="background: transparent; color: var(--muted); border: none;">
                📅 Mes
            </a>
            <a href="<?= base_url('appointments') ?>" class="button button-sm" style="background: var(--surface); color: var(--text); border: none; box-shadow: var(--shadow-sm);">
                📋 Llista
            </a>
        </div>

        <a href="<?= base_url('appointments/create') ?>" class="button primary" style="font-weight: 700;">
            + <?= e(__('agenda_new')) ?>
        </a>
    </div>
</div>

<!-- PESTAÑAS: PRÓXIMAS VS PASADAS -->
<div style="display: flex; gap: .5rem; border-bottom: 2px solid var(--border); margin-bottom: 1.5rem; overflow-x: auto; padding-bottom: 2px;">
    <a href="<?= base_url('appointments?tab=upcoming') ?>"
       class="button <?= $tab === 'upcoming' ? '' : 'button-secondary' ?>"
       style="border-radius: var(--radius) var(--radius) 0 0; font-size: .9rem; padding: .5rem 1.25rem;">
        ⏳ <?= e(__('agenda_upcoming')) ?> (<?= $totalUpcoming ?>)
    </a>
    <a href="<?= base_url('appointments?tab=past') ?>"
       class="button <?= $tab === 'past' ? '' : 'button-secondary' ?>"
       style="border-radius: var(--radius) var(--radius) 0 0; font-size: .9rem; padding: .5rem 1.25rem;">
        📂 <?= e(__('agenda_past')) ?> (<?= $totalPast ?>)
    </a>
</div>

<?php if (empty($appointments)): ?>
    <div class="card" style="text-align: center; padding: 3rem 1.5rem; color: var(--muted);">
        <div style="font-size: 3rem; margin-bottom: .75rem;">📅</div>
        <h3 style="font-size: 1.15rem; color: var(--text);"><?= $tab === 'upcoming' ? 'No tens cites properes programades' : 'No hi ha cites passades registrades' ?></h3>
        <p style="font-size: .875rem; margin-top: .35rem; max-width: 460px; margin-left: auto; margin-right: auto;">
            Pots crear una nova cita per a una entrevista de treball, una sessió de seguiment amb el teu orientador o una tutoria virtual.
        </p>
        <div style="margin-top: 1.25rem;">
            <a href="<?= base_url('appointments/create') ?>" class="button primary">+ <?= e(__('agenda_new')) ?></a>
        </div>
    </div>
<?php else: ?>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.25rem; margin-bottom: 2rem;">
        <?php foreach ($appointments as $a): ?>
            <?php
            $isToday = ($a['appointment_date'] === $today);
            $hasCoords = (!empty($a['latitude']) && !empty($a['longitude']));
            $meetUrl = $a['meeting_url'] ?: (!empty($a['meeting_room_id']) ? base_url('meet/room?room=' . urlencode($a['meeting_room_id'])) : null);
            ?>
            <div class="card" style="display: flex; flex-direction: column; justify-content: space-between; border-left: 4px solid <?= $isToday ? 'var(--primary)' : ($tab === 'upcoming' ? '#16a34a' : 'var(--muted)') ?>; margin-bottom: 0;">
                <div>
                    <!-- Encabezado de la tarjeta -->
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: .5rem; margin-bottom: .75rem;">
                        <div>
                            <span class="badge <?= $isToday ? 'badge-danger' : ($tab === 'upcoming' ? 'badge-success' : 'badge-warning') ?>" style="font-size: .75rem;">
                                <?= $isToday ? '🔴 Avui' : e(format_date($a['appointment_date'])) ?>
                            </span>
                            <?php if (!empty($a['appointment_time'])): ?>
                                <span style="font-size: .85rem; font-weight: 700; color: var(--text); margin-left: 4px;">
                                    ⏰ <?= e(substr($a['appointment_time'], 0, 5)) ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <?php if (!empty($a['duration_minutes'])): ?>
                            <span style="font-size: .75rem; color: var(--muted); background: #f1f5f9; padding: 2px 6px; border-radius: 4px;">
                                ⏱️ <?= (int)$a['duration_minutes'] ?> min
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- Título -->
                    <h3 style="font-size: 1.1rem; margin-bottom: .5rem; color: var(--text); line-height: 1.3;">
                        <?= e($a['title']) ?>
                    </h3>

                    <?php if (Auth::isAdmin() && !empty($a['user_name'])): ?>
                        <div style="font-size: .8rem; color: var(--muted); margin-bottom: .5rem;">
                            👤 Candidat: <strong><?= e($a['user_name']) ?></strong>
                        </div>
                    <?php endif; ?>

                    <!-- Lugar / Zona -->
                    <?php if (!empty($a['location']) || !empty($a['zone'])): ?>
                        <div style="display: flex; align-items: baseline; gap: .35rem; font-size: .85rem; color: var(--text-secondary); margin-bottom: .5rem;">
                            <span>📍</span>
                            <span>
                                <?= e($a['location'] ?: '') ?>
                                <?php if (!empty($a['zone'])): ?>
                                    <em>(<?= e(option_label('appointment_zone', $a['zone']) ?: $a['zone']) ?>)</em>
                                <?php endif; ?>
                            </span>
                        </div>
                    <?php endif; ?>

                    <!-- Notas -->
                    <?php if (!empty($a['notes'])): ?>
                        <p style="font-size: .825rem; color: var(--muted); background: #f8fafc; padding: .5rem .75rem; border-radius: var(--radius-sm); border: 1px solid var(--border-light); margin-bottom: .75rem;">
                            <?= nl2br(e($a['notes'])) ?>
                        </p>
                    <?php endif; ?>

                    <!-- Enlace Meet Si existe -->
                    <?php if ($meetUrl): ?>
                        <div style="margin-bottom: .75rem;">
                            <a href="<?= e($meetUrl) ?>" target="_blank" class="button button-sm" style="background: #7c3aed; color: white; width: 100%; font-weight: 600;">
                                📹 Entrar a la Sala Virtual Meet
                            </a>
                        </div>
                    <?php endif; ?>

                    <!-- Botón Mapa si tiene coordenadas -->
                    <?php if ($hasCoords): ?>
                        <div style="margin-bottom: .75rem;">
                            <a href="https://www.openstreetmap.org/?mlat=<?= $a['latitude'] ?>&mlon=<?= $a['longitude'] ?>#map=16/<?= $a['latitude'] ?>/<?= $a['longitude'] ?>"
                               target="_blank"
                               rel="noopener"
                               class="button button-sm button-secondary"
                               style="width: 100%;">
                                🗺️ Veure Ubicació en el Mapa
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Acciones en el pie de la tarjeta -->
                <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border-light); padding-top: .75rem; margin-top: .5rem;">
                    <a href="<?= base_url('appointments/edit?id=' . (int)$a['id']) ?>" class="button button-sm button-secondary">
                        ✏️ <?= e(__('edit')) ?>
                    </a>

                    <form action="<?= base_url('appointments/archive?id=' . (int)$a['id']) ?>" method="POST" style="display: inline;" data-confirm="<?= e(__('confirm_archive')) ?>">
                        <?= csrf_field() ?>
                        <button type="submit" class="button button-sm" style="background: transparent; color: var(--error); border: 1px solid #fecaca;">
                            🗑️ Archivar
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>