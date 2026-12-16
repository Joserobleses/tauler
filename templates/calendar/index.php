<?php
declare(strict_types=1);

use App\Auth;
use App\CalendarService;

$pageTitle = __('calendar_title');
require dirname(__DIR__) . '/partials/header.php';

$user = Auth::user();

// Mes/año desde querystring o hoy
$year = isset($_GET['year']) ? max(2000, min(2100, (int)$_GET['year'])) : (int)date('Y');
$month = isset($_GET['month']) ? max(1, min(12, (int)$_GET['month'])) : (int)date('n');

$prevMonth = $month === 1 ? 12 : $month - 1;
$prevYear  = $month === 1 ? $year - 1 : $year;
$nextMonth = $month === 12 ? 1 : $month + 1;
$nextYear  = $month === 12 ? $year + 1 : $year;

$firstDayTs = mktime(0, 0, 0, $month, 1, $year);
$daysInMonth = (int)date('t', $firstDayTs);
// Lunes = 1 ... Domingo = 7
$firstWeekday = (int)date('N', $firstDayTs);
$today = date('Y-m-d');

$events = CalendarService::getEventsForMonth($year, $month, Auth::isAdmin() ? null : (int)$user['id']);

$dows = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];

$monthNamesCatalan = [
    1 => 'Gener', 2 => 'Febrer', 3 => 'Març', 4 => 'Abril',
    5 => 'Maig', 6 => 'Juny', 7 => 'Juliol', 8 => 'Agost',
    9 => 'Setembre', 10 => 'Octubre', 11 => 'Novembre', 12 => 'Desembre'
];
$monthTitle = $monthNamesCatalan[$month] ?? __('calendar_month_' . $month);
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: .75rem;">
    <div>
        <h1 style="font-size: 1.6rem; margin-bottom: .25rem;">📅 Agenda i Calendari</h1>
        <p style="color: var(--muted); font-size: .9rem;">Planificació mensual d'entrevistes, formacions, autocandidatures i tutories.</p>
    </div>

    <!-- BOTONES DE ACCIÓN Y VISTAS -->
    <div style="display: flex; gap: .5rem; align-items: center; flex-wrap: wrap;">
        <div style="display: flex; background: #e2e8f0; border-radius: var(--radius-sm); padding: 2px;">
            <a href="<?= base_url('calendar?year=' . $year . '&month=' . $month) ?>" class="button button-sm" style="background: var(--surface); color: var(--text); border: none; box-shadow: var(--shadow-sm);">
                📅 Mes
            </a>
            <a href="<?= base_url('appointments') ?>" class="button button-sm" style="background: transparent; color: var(--muted); border: none;">
                📋 Llista de Cites
            </a>
        </div>

        <a href="<?= base_url('appointments/create') ?>" class="button primary" style="font-weight: 700;">
            + Nova Cita
        </a>
    </div>
</div>

<div class="calendar-wrap">
    <!-- NAVEGADOR DE MESES -->
    <div class="calendar-header">
        <h2 style="font-size: 1.25rem; margin: 0; color: var(--text);">
            <?= e($monthTitle) ?> <span style="color: var(--primary); font-weight: 800;"><?= $year ?></span>
        </h2>

        <div class="calendar-nav">
            <a href="<?= base_url('calendar?year=' . $prevYear . '&month=' . $prevMonth) ?>" aria-label="<?= e(__('calendar_prev')) ?>" title="Mes anterior">
                ◀
            </a>
            <a href="<?= base_url('calendar?year=' . date('Y') . '&month=' . date('n')) ?>" style="<?= ($year == date('Y') && $month == date('n')) ? 'background: var(--primary); color: white; border-color: var(--primary);' : '' ?>">
                Avui
            </a>
            <a href="<?= base_url('calendar?year=' . $nextYear . '&month=' . $nextMonth) ?>" aria-label="<?= e(__('calendar_next')) ?>" title="Mes següent">
                ▶
            </a>
        </div>
    </div>

    <!-- CUADRÍCULA DEL CALENDARIO -->
    <div class="calendar-grid" role="grid" aria-label="<?= e(__('calendar_title')) ?>">
        <?php foreach ($dows as $dow): ?>
            <div class="calendar-dow" role="columnheader"><?= e(__('calendar_day_' . $dow)) ?></div>
        <?php endforeach; ?>

        <?php
        // Celdas vacías antes del día 1
        for ($i = 1; $i < $firstWeekday; $i++): ?>
            <div class="calendar-day outside" role="gridcell" aria-hidden="true"></div>
        <?php endfor; ?>

        <?php for ($day = 1; $day <= $daysInMonth; $day++):
            $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $day);
            $ts = mktime(0, 0, 0, $month, $day, $year);
            $weekday = (int)date('N', $ts);
            $isToday = $dateStr === $today;
            $isWeekend = in_array($weekday, [6, 7], true);
            $classes = 'calendar-day';
            if ($isToday) $classes .= ' today';
            if ($isWeekend) $classes .= ' weekend';
            $dayEvents = $events[$dateStr] ?? [];
            $hasEvents = !empty($dayEvents);
        ?>
            <div class="<?= $classes ?>" role="gridcell" aria-label="<?= e($dateStr) ?>" data-date="<?= e($dateStr) ?>" data-calendar-day="<?= e($dateStr) ?>" tabindex="0">
                <div class="day-number">
                    <span><?= $day ?></span>
                    <a href="<?= base_url('appointments/create?date=' . $dateStr) ?>"
                       class="day-add"
                       title="<?= e(__('calendar_add_on_day')) ?> <?= e($dateStr) ?>"
                      
                       aria-label="<?= e(__('calendar_add_on_day')) ?> <?= e($dateStr) ?>">+</a>
                </div>

                <!-- Eventos en Desktop / Tablet -->
                <div class="day-events">
                    <?php $max = 3; $shown = 0; foreach ($dayEvents as $ev): ?>
                        <?php if ($shown >= $max): break; endif; ?>
                        <?php
                        $targetUrl = match($ev['type']) {
                            'appointment' => base_url('appointments/edit?id=' . (int)$ev['id']),
                            'job' => base_url('jobs/detail?id=' . (int)$ev['id']),
                            'training' => base_url('trainings/detail?id=' . (int)$ev['id']),
                            default => base_url('self-applications/detail?id=' . (int)$ev['id'])
                        };
                        ?>
                        <a href="<?= $targetUrl ?>"
                           class="event-chip <?= e($ev['type']) ?>"
                           title="<?= e($ev['full_title']) ?>"
                          >
                            <?= e($ev['full_title']) ?>
                        </a>
                        <?php $shown++; ?>
                    <?php endforeach; ?>

                    <?php if (count($dayEvents) > $max): ?>
                        <span class="event-more">+<?= count($dayEvents) - $max ?> més</span>
                    <?php endif; ?>
                </div>

                <!-- Indicador de eventos para móvil -->
                <?php if ($hasEvents): ?>
                    <div style="display: none;" class="mobile-dots">
                        <?php foreach (array_slice($dayEvents, 0, 3) as $ev): ?>
                            <span style="display:inline-block; width:5px; height:5px; border-radius:50%; background: <?= $ev['type'] === 'appointment' ? '#16a34a' : ($ev['type'] === 'job' ? '#0284c7' : ($ev['type'] === 'training' ? '#0891b2' : '#f59e0b')) ?>;"></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endfor; ?>

        <?php
        // Completar la última fila con celdas vacías
        $totalCells = $firstWeekday - 1 + $daysInMonth;
        $remainder = $totalCells % 7;
        if ($remainder > 0) {
            for ($i = 0; $i < 7 - $remainder; $i++) {
                echo '<div class="calendar-day outside" role="gridcell" aria-hidden="true"></div>';
            }
        }
        ?>
    </div>

    <!-- LEYENDA -->
    <div class="calendar-legend">
        <div class="legend-item"><span class="legend-dot" style="background: #0284c7;"></span> 💼 <?= e(__('calendar_event_job')) ?></div>
        <div class="legend-item"><span class="legend-dot" style="background: #0891b2;"></span> 🎓 <?= e(__('calendar_event_training')) ?></div>
        <div class="legend-item"><span class="legend-dot" style="background: #f59e0b;"></span> 📨 <?= e(__('calendar_event_self')) ?></div>
        <div class="legend-item"><span class="legend-dot" style="background: #16a34a;"></span> 📅 <?= e(__('calendar_event_appointment')) ?></div>
    </div>
</div>

<!-- DETALLE DEL DÍA SELECCIONADO (ESPECIALMENTE PRÁCTICO EN MÓVIL Y TABLET) -->
<div id="dayDetailPanel" class="card" style="margin-top: 1.5rem; display: none;">
    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border); padding-bottom: .75rem; margin-bottom: 1rem;">
        <div>
            <h3 style="font-size: 1.15rem; margin: 0; color: var(--text);" id="dayDetailTitle">Esdeveniments del dia</h3>
            <span style="font-size: .8rem; color: var(--muted);" id="dayDetailSubtitle"></span>
        </div>
        <a href="#" id="dayDetailAddBtn" class="button button-sm primary">+ Afegir Cita</a>
    </div>

    <div id="dayDetailEventsList" style="display: flex; flex-direction: column; gap: .75rem;">
        <!-- Se rellena dinámicamente con JavaScript -->
    </div>
</div>

<script nonce="<?= csp_nonce() ?>">
const calendarEvents = <?= json_encode($events) ?>;
const baseUrlStr = '<?= base_url('') ?>';

function selectCalendarDay(dateStr) {
    const panel = document.getElementById('dayDetailPanel');
    const title = document.getElementById('dayDetailTitle');
    const subtitle = document.getElementById('dayDetailSubtitle');
    const addBtn = document.getElementById('dayDetailAddBtn');
    const list = document.getElementById('dayDetailEventsList');

    if (!panel) return;

    // Resaltar día seleccionado
    document.querySelectorAll('.calendar-day').forEach(el => el.classList.remove('selected-day'));
    const selectedCell = document.querySelector(`.calendar-day[data-date="${dateStr}"]`);
    if (selectedCell) selectedCell.classList.add('selected-day');

    const dayEvs = calendarEvents[dateStr] || [];

    const d = new Date(dateStr + 'T00:00:00');
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const dateFormatted = d.toLocaleDateString('ca-ES', options);

    title.textContent = dateFormatted.charAt(0).toUpperCase() + dateFormatted.slice(1);
    subtitle.textContent = dayEvs.length ? `${dayEvs.length} esdeveniments programats` : 'Sense esdeveniments per a aquesta data';
    addBtn.href = baseUrlStr + 'appointments/create?date=' + dateStr;

    list.innerHTML = '';

    if (dayEvs.length === 0) {
        list.innerHTML = `
            <div style="text-align: center; color: var(--muted); padding: 1.5rem; font-size: .9rem;">
                No hi ha cites ni esdeveniments per a aquest dia. Pots programar-ne un amb el botó "+ Afegir Cita".
            </div>
        `;
    } else {
        dayEvs.forEach(function(ev) {
            let typeBadge = '';
            let targetUrl = baseUrlStr + 'appointments/edit?id=' + ev.id;
            if (ev.type === 'job') {
                typeBadge = '<span class="badge badge-info">💼 Candidatura</span>';
                targetUrl = baseUrlStr + 'jobs/detail?id=' + ev.id;
            } else if (ev.type === 'training') {
                typeBadge = '<span class="badge" style="background:#ecfeff; color:#0e7490;">🎓 Formació</span>';
                targetUrl = baseUrlStr + 'trainings/detail?id=' + ev.id;
            } else if (ev.type === 'self_app') {
                typeBadge = '<span class="badge badge-warning">📨 Autocandidatura</span>';
                targetUrl = baseUrlStr + 'self-applications/detail?id=' + ev.id;
            } else {
                typeBadge = '<span class="badge badge-success">📅 Cita</span>';
            }

            const card = document.createElement('div');
            card.style.cssText = 'background:#f8fafc; border:1px solid var(--border); border-radius:var(--radius-sm); padding:.75rem 1rem; display:flex; justify-content:space-between; align-items:center; gap:1rem; flex-wrap:wrap;';
            card.innerHTML = `
                <div>
                    <div style="display:flex; align-items:center; gap:.5rem; margin-bottom:4px;">
                        ${typeBadge}
                        <strong style="font-size:.95rem;">${ev.full_title}</strong>
                    </div>
                </div>
                <a href="${targetUrl}" class="button button-secondary button-sm">Veure Detall ➔</a>
            `;
            list.appendChild(card);
        });
    }

    panel.style.display = 'block';
    panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

document.addEventListener('DOMContentLoaded', function() {
    // Si hoy tiene eventos o en móvil, preseleccionar hoy
    const todayStr = '<?= $today ?>';
    const monthStr = '<?= sprintf("%04d-%02d", $year, $month) ?>';
    if (todayStr.startsWith(monthStr)) {
        selectCalendarDay(todayStr);
    }
});
</script>

<style>
.calendar-day.selected-day {
    outline: 2px solid var(--accent);
    background: #fffbeb !important;
}
@media (max-width: 768px) {
    .calendar-day .day-events { display: none; }
    .calendar-day .mobile-dots { display: flex; gap: 2px; justify-content: center; margin-top: 4px; }
    .calendar-day { cursor: pointer; }
}
</style>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>