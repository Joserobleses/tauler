<?php
declare(strict_types=1);

use App\Auth;
use App\CvService;
use App\TaskNoteService;

$candidateId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$db = getDB();

$stmt = $db->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute(['id' => $candidateId]);
$candidate = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$candidate) {
    flash('error', 'Candidato no encontrado.');
    header('Location: ' . base_url('counselor/candidates'));
    exit;
}

$pageTitle = 'Ficha de Seguimiento: ' . $candidate['name'];
require dirname(__DIR__) . '/partials/header.php';

$user = Auth::user();
$cv = CvService::getFullCV($candidateId);
$notes = TaskNoteService::getNotesForCandidate($candidateId, true);
$tasks = TaskNoteService::getTasksForCandidate($candidateId);

// Actividad reciente del candidato
$stmt = $db->prepare("
    SELECT * FROM notifications 
    WHERE sender_id = :cid 
    ORDER BY created_at DESC 
    LIMIT 10
");
$stmt->execute(['cid' => $candidateId]);
$recentActivities = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 style="margin-bottom: .25rem;"><?= e($pageTitle) ?></h1>
        <p style="color: var(--muted);">📧 <?= e($candidate['email']) ?> <?= $candidate['phone'] ? '· 📞 ' . e($candidate['phone']) : '' ?></p>
    </div>
    <div class="toolbar" style="margin-bottom: 0;">
        <a href="<?= base_url('cv/view?user_id=' . $candidateId) ?>" target="_blank" class="button">
            👁️ Ver CV 1 Página
        </a>
        <a href="<?= base_url('chat?user_id=' . $candidateId) ?>" class="button button-secondary">
            💬 Abrir Chat
        </a>
        <a href="<?= base_url('counselor/candidates') ?>" class="button button-secondary">
            ← Volver a Candidatos
        </a>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(380px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    
    <!-- METAS Y RETOS ASIGNADOS (CHALLENGES) -->
    <section class="card">
        <h2 style="font-size: 1.15rem; margin-top: 0; margin-bottom: 1rem; display: flex; justify-content: space-between; align-items: center;">
            <span>🎯 Metas y Retos Semanales</span>
        </h2>

        <?php if (empty($tasks)): ?>
            <p style="color: var(--muted); font-size: .9rem;">No hay metas asignadas a este candidato.</p>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: .75rem; margin-bottom: 1.25rem;">
                <?php foreach ($tasks as $t): ?>
                    <div style="padding: .75rem; border: 1px solid var(--border); border-radius: var(--radius); background: #fafbfc;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                            <div>
                                <strong style="font-size: .95rem; text-decoration: <?= $t['status'] === 'completed' ? 'line-through' : 'none' ?>;">
                                    <?= e($t['title']) ?>
                                </strong>
                                <?php if (!empty($t['description'])): ?>
                                    <p style="font-size: .85rem; color: var(--muted); margin-top: .2rem;"><?= e($t['description']) ?></p>
                                <?php endif; ?>
                                <?php if (!empty($t['due_date'])): ?>
                                    <p style="font-size: .8rem; color: #b45309; margin-top: .2rem;">⏳ Límite: <?= e(format_date($t['due_date'])) ?></p>
                                <?php endif; ?>
                            </div>
                            <div style="display: flex; gap: .3rem; align-items: center;">
                                <span class="badge <?= $t['status'] === 'completed' ? 'badge-success' : 'badge-warning' ?>" style="font-size: .7rem;">
                                    <?= e($t['status']) ?>
                                </span>
                                <form action="<?= base_url('counselor/tasks/delete?id=' . $t['id'] . '&candidate_id=' . $candidateId) ?>" method="post" data-confirm="<?= e(__('confirm_delete_task')) ?>">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="link-button" style="color: var(--error); font-size: .8rem;">🗑️</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Formulario para asignar nueva meta -->
        <details style="background: #f8fafc; border: 1px dashed var(--border); padding: .85rem; border-radius: var(--radius);">
            <summary style="font-weight: 600; cursor: pointer; color: var(--primary);">+ <?= e(__('tasks_new')) ?></summary>
            <form action="<?= base_url('counselor/tasks/save') ?>" method="post" style="margin-top: .75rem;">
                <?= csrf_field() ?>
                <input type="hidden" name="candidato_id" value="<?= $candidateId ?>">
                <div class="form-group">
                    <label>Título de la Meta *</label>
                    <input type="text" name="title" placeholder="Ej. Adaptar CV para sector Logística" required>
                </div>
                <div class="form-group">
                    <label>Descripción / Instrucciones</label>
                    <textarea name="description" rows="2" placeholder="Detalles de la tarea a realizar..."></textarea>
                </div>
                <div class="form-group">
                    <label>Fecha Límite</label>
                    <input type="date" name="due_date">
                </div>
                <button type="submit" class="button button-sm">Asignar Meta</button>
            </form>
        </details>
    </section>

    <!-- NOTAS DE MENTORÍA (PRIVADAS Y COMPARTIDAS) -->
    <section class="card">
        <h2 style="font-size: 1.15rem; margin-top: 0; margin-bottom: 1rem;">📝 <?= e(__('notes_title')) ?></h2>

        <?php if (empty($notes)): ?>
            <p style="color: var(--muted); font-size: .9rem;">No hay notas registradas para este candidato.</p>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: .75rem; margin-bottom: 1.25rem;">
                <?php foreach ($notes as $n): ?>
                    <div style="padding: .75rem; border: 1px solid var(--border); border-radius: var(--radius); background: <?= $n['is_private'] ? '#fefce8' : '#eff6ff' ?>;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: .25rem;">
                            <strong><?= e($n['title']) ?></strong>
                            <div style="display: flex; gap: .4rem; align-items: center;">
                                <span class="badge <?= $n['is_private'] ? 'badge-warning' : 'badge-info' ?>" style="font-size: .7rem;">
                                    <?= $n['is_private'] ? '🔒 Privada' : '📢 Compartida' ?>
                                </span>
                                <form action="<?= base_url('counselor/notes/delete?id=' . $n['id'] . '&candidate_id=' . $candidateId) ?>" method="post" data-confirm="<?= e(__('confirm_delete_note')) ?>">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="link-button" style="color: var(--error); font-size: .8rem;">🗑️</button>
                                </form>
                            </div>
                        </div>
                        <p style="font-size: .85rem; color: var(--text); margin-top: .25rem;"><?= nl2br(e($n['content'])) ?></p>
                        <div style="font-size: .75rem; color: var(--muted); margin-top: .35rem;">
                            Orientador: <?= e($n['orientador_name']) ?> · <?= e(format_datetime($n['created_at'])) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Formulario para agregar nota -->
        <details style="background: #f8fafc; border: 1px dashed var(--border); padding: .85rem; border-radius: var(--radius);">
            <summary style="font-weight: 600; cursor: pointer; color: var(--primary);">+ <?= e(__('notes_new')) ?></summary>
            <form action="<?= base_url('counselor/notes/save') ?>" method="post" style="margin-top: .75rem;">
                <?= csrf_field() ?>
                <input type="hidden" name="candidato_id" value="<?= $candidateId ?>">
                <div class="form-group">
                    <label>Título de la Nota / Sesión *</label>
                    <input type="text" name="title" placeholder="Ej. Sesión de preparación de entrevista" required>
                </div>
                <div class="form-group">
                    <label>Contenido del Feedback / Observaciones *</label>
                    <textarea name="content" rows="3" placeholder="Anotaciones de la sesión..." required></textarea>
                </div>
                <div class="form-group">
                    <label style="font-weight: 500; font-size: .875rem;">
                        <input type="checkbox" name="is_private" value="1" checked>
                        🔒 Nota privada (Solo visible para el equipo de orientación)
                    </label>
                </div>
                <button type="submit" class="button button-sm">Guardar Nota</button>
            </form>
        </details>
    </section>
</div>

<!-- ACTIVIDAD RECIENTE DEL CANDIDATO -->
<section class="card">
    <h2 style="font-size: 1.15rem; margin-top: 0; margin-bottom: 1rem;">🕒 Registro de Actividad Reciente del Candidato</h2>
    <?php if (empty($recentActivities)): ?>
        <p style="color: var(--muted); font-size: .9rem;">No hay acciones registradas recientemente.</p>
    <?php else: ?>
        <div style="display: flex; flex-direction: column; gap: .5rem;">
            <?php foreach ($recentActivities as $act): ?>
                <div style="padding: .5rem .75rem; border: 1px solid var(--border); border-radius: 6px; background: #fafbfc; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <strong style="font-size: .9rem;"><?= e($act['title']) ?></strong>
                        <p style="font-size: .825rem; color: var(--muted); margin: 0;"><?= e($act['message']) ?></p>
                    </div>
                    <span style="font-size: .75rem; color: var(--muted);"><?= e(format_datetime($act['created_at'])) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
