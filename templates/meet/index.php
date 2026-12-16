<?php
declare(strict_types=1);

use App\Auth;
use App\CalendarService;

$pageTitle = __('meet_title');
require dirname(__DIR__) . '/partials/header.php';

$user = Auth::user();
$isAdmin = Auth::isAdmin();

$upcomingMeets = CalendarService::getUpcomingAppointments($isAdmin ? null : (int)$user['id'], 10);
$scheduledWithMeet = array_filter($upcomingMeets, fn($a) => !empty($a['meeting_room_id']) || !empty($a['meeting_url']));
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 style="margin-bottom: .25rem;"><?= e($pageTitle) ?></h1>
        <p style="color: var(--muted);"><?= e(__('meet_subtitle')) ?></p>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(360px, 1fr)); gap: 1.5rem;">
    
    <!-- GENERADOR / ACCESO RÁPIDO A SALA MEET -->
    <section class="card">
        <h2 style="font-size: 1.15rem; margin-top: 0; margin-bottom: 1rem;">📹 Iniciar Sala de Videollamada Inmediata</h2>
        
        <p style="font-size: .875rem; color: var(--muted); margin-bottom: 1rem;">
            Crea una sala de videollamada instantánea con pizarra digital interactiva, chat interno y opción de compartir pantalla.
        </p>

        <form action="<?= base_url('meet/room') ?>" method="get" target="_blank" style="margin-bottom: 1.25rem;">
            <div class="form-group">
                <label for="room">Nombre o Identificador de la Sala</label>
                <input type="text" id="room" name="room" value="sesion-<?= bin2hex(random_bytes(4)) ?>" required>
            </div>
            
            <div style="background: #f8fafc; border: 1px solid var(--border); padding: .75rem; border-radius: var(--radius); margin-bottom: 1rem; font-size: .825rem; color: #475569;">
                ⚖️ <strong>Aviso legal sobre grabación:</strong> <?= e(__('meet_disclaimer')) ?>
            </div>

            <button type="submit" class="button" style="width: 100%;">
                🚀 <?= e(__('meet_join')) ?> (Abrir Sala)
            </button>
        </form>
    </section>

    <!-- REUNIONES PROGRAMADAS CON ENLACE MEET -->
    <section class="card">
        <h2 style="font-size: 1.15rem; margin-top: 0; margin-bottom: 1rem;">📅 Videollamadas Programadas en Agenda</h2>

        <?php if (empty($scheduledWithMeet)): ?>
            <p style="color: var(--muted); font-size: .9rem;">No hay videollamadas programadas próximamente.</p>
            <p style="margin-top: 1rem;">
                <a href="<?= base_url('appointments/create') ?>" class="button button-sm button-secondary">
                    + Agendar cita con Meet
                </a>
            </p>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: .75rem;">
                <?php foreach ($scheduledWithMeet as $a): ?>
                    <div style="padding: .75rem; border: 1px solid var(--border); border-radius: var(--radius); background: #fafbfc;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: .35rem;">
                            <strong><?= e(format_date($a['appointment_date'])) ?> <?= e($a['appointment_time'] ? substr($a['appointment_time'], 0, 5) : '') ?></strong>
                            <a href="<?= base_url('meet/room?room=' . urlencode($a['meeting_room_id'] ?: 'sesion-' . $a['id'])) ?>" target="_blank" class="button button-sm" style="font-size: .8rem; padding: .25rem .6rem;">
                                Entrar a Sala →
                            </a>
                        </div>
                        <div style="font-weight: 600; font-size: .9rem;"><?= e($a['title']) ?></div>
                        <?php if (!empty($a['notes'])): ?>
                            <div style="font-size: .8rem; color: var(--muted); margin-top: 2px;"><?= e($a['notes']) ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
