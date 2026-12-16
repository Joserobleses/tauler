<?php
declare(strict_types=1);

use App\Auth;

$pageTitle = __('menu_counselor_candidates');
require dirname(__DIR__) . '/partials/header.php';

$db = getDB();
$user = Auth::user();

// Obtener candidatos con sus estadísticas
$stmt = $db->query("
    SELECT u.id, u.name, u.email, u.phone, u.last_login_at,
           (SELECT COUNT(*) FROM job_applications j WHERE j.user_id = u.id AND j.is_archived = 0) AS active_jobs,
           (SELECT COUNT(*) FROM trainings t WHERE t.user_id = u.id AND t.is_archived = 0) AS active_trainings,
           (SELECT COUNT(*) FROM self_applications sa WHERE sa.user_id = u.id AND sa.is_archived = 0) AS active_self_apps,
           (SELECT COUNT(*) FROM counselor_tasks ct WHERE ct.candidato_id = u.id AND ct.status != 'completed') AS pending_tasks,
           (SELECT COUNT(*) FROM video_cvs v WHERE v.user_id = u.id) AS video_count
    FROM users u
    JOIN roles r ON u.role_id = r.id
    WHERE r.name = 'candidato' AND u.is_active = 1
    ORDER BY u.name ASC
");
$candidates = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 style="margin-bottom: .25rem;"><?= e($pageTitle) ?></h1>
        <p style="color: var(--muted);">Panel de seguimiento individual, asignaciones y asesoramiento de demandantes de empleo.</p>
    </div>
    <div class="toolbar" style="margin-bottom: 0;">
        <a href="<?= base_url('counselor/activity') ?>" class="button button-secondary">
            📋 <?= e(__('menu_counselor_activity')) ?>
        </a>
    </div>
</div>

<section class="card">
    <?php if (empty($candidates)): ?>
        <p style="color: var(--muted); font-size: .9rem;">No hay candidatos registrados en la plataforma actualmente.</p>
    <?php else: ?>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Candidato / Contacto</th>
                        <th>Ofertas Activas</th>
                        <th>Formaciones</th>
                        <th>Autocandidaturas</th>
                        <th>Metas Pendientes</th>
                        <th>Video CV</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($candidates as $c): ?>
                        <tr>
                            <td>
                                <strong><a href="<?= base_url('counselor/candidate-detail?id=' . $c['id']) ?>"><?= e($c['name']) ?></a></strong>
                                <div style="font-size: .8rem; color: var(--muted);">📧 <?= e($c['email']) ?> <?= $c['phone'] ? '· 📞 ' . e($c['phone']) : '' ?></div>
                            </td>
                            <td>
                                <span class="badge badge-info"><?= $c['active_jobs'] ?></span>
                            </td>
                            <td>
                                <span class="badge badge-info" style="background:#e0f2fe; color:#0369a1;"><?= $c['active_trainings'] ?></span>
                            </td>
                            <td>
                                <span class="badge badge-warning"><?= $c['active_self_apps'] ?></span>
                            </td>
                            <td>
                                <?php if ($c['pending_tasks'] > 0): ?>
                                    <span class="badge badge-danger"><?= $c['pending_tasks'] ?> pendientes</span>
                                <?php else: ?>
                                    <span class="badge badge-success">Al día</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= $c['video_count'] > 0 ? '🎥 ' . $c['video_count'] . ' ver.' : '<span style="color:var(--muted);">-</span>' ?>
                            </td>
                            <td>
                                <div style="display: flex; gap: .4rem; flex-wrap: wrap;">
                                    <a href="<?= base_url('counselor/candidate-detail?id=' . $c['id']) ?>" class="button button-sm" title="Ver ficha 360°">
                                        Ficha 360°
                                    </a>
                                    <a href="<?= base_url('cv/view?user_id=' . $c['id']) ?>" target="_blank" class="button button-sm button-secondary" title="Ver CV 1 Página">
                                        📄 CV
                                    </a>
                                    <a href="<?= base_url('chat?user_id=' . $c['id']) ?>" class="button button-sm button-secondary" title="Chatear">
                                        💬
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
