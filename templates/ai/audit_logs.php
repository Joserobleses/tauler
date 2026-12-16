<?php
declare(strict_types=1);

use App\Auth;

$pageTitle = __('ai_audit_log_title');
require dirname(__DIR__) . '/partials/header.php';

$db = getDB();
$stmt = $db->query("
    SELECT l.*, u.name AS candidate_name, o.name AS orientador_name
    FROM ai_audit_logs l
    LEFT JOIN users u ON l.user_id = u.id
    LEFT JOIN users o ON l.orientador_id = o.id
    ORDER BY l.created_at DESC
    LIMIT 100
");
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 style="margin-bottom: .25rem;"><?= e($pageTitle) ?></h1>
        <p style="color: var(--muted);">Trazabilidad obligatoria conforme al Artículo de Logging para sistemas de empleo de la Ley de IA de la UE.</p>
    </div>
    <div>
        <a href="<?= base_url('ai/review') ?>" class="button button-secondary">← Volver al Copiloto</a>
    </div>
</div>

<section class="card">
    <?php if (empty($logs)): ?>
        <p style="color: var(--muted); font-size: .9rem;">No hay registros de auditoría de IA todavía.</p>
    <?php else: ?>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Fecha y Hora</th>
                        <th>Candidato</th>
                        <th>Orientador Responsable</th>
                        <th>Acción Ejecutada</th>
                        <th>Motor / Modelo</th>
                        <th>IP Origen</th>
                        <th>Estadísticas de Anonimización</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td style="font-size: .85rem;"><?= e(format_datetime($log['created_at'])) ?></td>
                            <td><strong><?= e($log['candidate_name'] ?: 'Usuario #' . $log['user_id']) ?></strong></td>
                            <td><?= e($log['orientador_name'] ?: 'Orientador #' . $log['orientador_id']) ?></td>
                            <td><span class="badge badge-info"><?= e($log['action_name']) ?></span></td>
                            <td style="font-size: .85rem; font-family: monospace;"><?= e($log['model_used']) ?></td>
                            <td style="font-size: .85rem; color: var(--muted);"><?= e($log['ip_address'] ?? '127.0.0.1') ?></td>
                            <td style="font-size: .8rem; color: var(--muted);">
                                <?php
                                $stats = json_decode($log['anonymization_stats'] ?? '', true);
                                if ($stats && is_array($stats)) {
                                    echo "Emails: {$stats['emails_masked']}, Tel: {$stats['phones_masked']}, Nombres: {$stats['names_masked']}";
                                } else {
                                    echo "-";
                                }
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
