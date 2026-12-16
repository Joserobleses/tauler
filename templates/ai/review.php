<?php
declare(strict_types=1);

use App\Auth;
use App\AIService;
use App\CvService;

$pageTitle = __('ai_copilot_title');
require dirname(__DIR__) . '/partials/header.php';

$user = Auth::user();
$db = getDB();

// Verificar si estamos viendo una revisión específica
$reviewId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$review = null;
if ($reviewId > 0) {
    $stmt = $db->prepare("SELECT r.*, u.name AS candidate_name, u.email AS candidate_email FROM ai_reviews r JOIN users u ON r.user_id = u.id WHERE r.id = :id");
    $stmt->execute(['id' => $reviewId]);
    $review = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Lista de candidatos para solicitar nuevo análisis
$candidates = [];
if (Auth::isAdmin()) {
    $stmt = $db->query("
        SELECT u.id, u.name, u.email,
               (SELECT COUNT(*) FROM ai_reviews r WHERE r.user_id = u.id) AS review_count
        FROM users u
        JOIN roles r ON u.role_id = r.id
        WHERE r.name = 'candidato' AND u.is_active = 1
        ORDER BY u.name ASC
    ");
    $candidates = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Lista de revisiones históricas
$stmt = $db->query("
    SELECT r.*, u.name AS candidate_name, o.name AS orientador_name
    FROM ai_reviews r
    JOIN users u ON r.user_id = u.id
    JOIN users o ON r.orientador_id = o.id
    ORDER BY r.created_at DESC
    LIMIT 20
");
$allReviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 style="margin-bottom: .25rem;"><?= e($pageTitle) ?></h1>
        <p style="color: var(--muted);"><?= e(__('ai_copilot_subtitle')) ?></p>
    </div>
    <div>
        <a href="<?= base_url('ai/audit-logs') ?>" class="button button-secondary">
            📋 <?= e(__('ai_audit_log_title')) ?>
        </a>
    </div>
</div>

<!-- MARCO DE CUMPLIMIENTO ÉTICO Y LEGAL -->
<div style="background: #f0fdf4; border: 1px solid #86efac; padding: 1rem; border-radius: var(--radius); margin-bottom: 1.5rem; font-size: .875rem; color: #166534;">
    <strong>🛡️ Garantía de Cumplimiento Legal (RGPD & EU AI Act):</strong>
    <ul style="margin-left: 1.25rem; margin-top: .35rem;">
        <li><strong>Anonimización previa en servidor local:</strong> Nombres, teléfonos, correos y direcciones son ocultados antes de procesar el texto.</li>
        <li><strong>Supervisión Humana Obligatoria (Art. 22 RGPD):</strong> La IA actúa como copiloto; el orientador debe validar y editar siempre el informe antes de que el candidato tenga acceso.</li>
        <li><strong>Cero decisiones automatizadas de descarte.</strong></li>
    </ul>
</div>

<?php if ($review): ?>
    <!-- DETALLE Y EDICIÓN DE LA REVISIÓN EN CURSO (HUMAN IN THE LOOP) -->
    <?php
    $strengths = json_decode($review['strengths'] ?? '[]', true) ?: [];
    $weaknesses = json_decode($review['weaknesses'] ?? '[]', true) ?: [];
    $keywords = json_decode($review['missing_keywords'] ?? '[]', true) ?: [];
    $isApproved = $review['status'] === 'approved_to_candidate';
    ?>

    <div class="card" style="border-top: 4px solid var(--primary); margin-bottom: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; border-bottom: 1px solid var(--border); padding-bottom: .75rem;">
            <div>
                <h2 style="font-size: 1.25rem; margin: 0;">Revisión para: <strong><?= e($review['candidate_name']) ?></strong></h2>
                <span style="font-size: .85rem; color: var(--muted);"><?= e($review['candidate_email']) ?> · Fecha: <?= e(format_datetime($review['created_at'])) ?></span>
            </div>
            <div>
                <?php if ($isApproved): ?>
                    <span class="badge badge-success">✓ Aprobado y Entregado al Candidato</span>
                <?php else: ?>
                    <span class="badge badge-warning">⏳ Borrador (Requiere Validación del Orientador)</span>
                <?php endif; ?>
            </div>
        </div>

        <form action="<?= base_url('ai/approve') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="review_id" value="<?= $review['id'] ?>">

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem;">
                
                <!-- PUNTOS FUERTES -->
                <div>
                    <label style="color: #166534; font-weight: 700;">💪 <?= e(__('ai_strengths')) ?> (1 por línea)</label>
                    <textarea name="strengths" rows="4" style="border-color: #86efac;" <?= $isApproved ? 'readonly' : '' ?>><?= e(implode("\n", $strengths)) ?></textarea>
                </div>

                <!-- ÁREAS DE MEJORA -->
                <div>
                    <label style="color: #b45309; font-weight: 700;">⚠️ <?= e(__('ai_weaknesses')) ?> (1 por línea)</label>
                    <textarea name="weaknesses" rows="4" style="border-color: #fde68a;" <?= $isApproved ? 'readonly' : '' ?>><?= e(implode("\n", $weaknesses)) ?></textarea>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <!-- PALABRAS CLAVE ATS -->
                <div class="form-group">
                    <label style="color: #0369a1; font-weight: 700;">🔑 <?= e(__('ai_missing_keywords')) ?> (Separadas por comas)</label>
                    <input type="text" name="keywords" value="<?= e(implode(', ', $keywords)) ?>" <?= $isApproved ? 'readonly' : '' ?>>
                </div>

                <!-- PUNTUACIÓN DE AFINIDAD -->
                <div class="form-group">
                    <label style="font-weight: 700;">📊 <?= e(__('ai_match_score')) ?> (0-100)</label>
                    <input type="number" name="score" min="0" max="100" value="<?= (int)$review['sector_match_score'] ?>" <?= $isApproved ? 'readonly' : '' ?>>
                </div>
            </div>

            <!-- NOTAS Y CONSEJOS DEL ORIENTADOR -->
            <div class="form-group">
                <label style="font-weight: 700;">📝 <?= e(__('ai_orientador_notes')) ?> (Comentarios finales para el candidato)</label>
                <textarea name="notes" rows="3" placeholder="Añade tus indicaciones personalizadas..." <?= $isApproved ? 'readonly' : '' ?>><?= e($review['orientador_notes'] ?? '') ?></textarea>
            </div>

            <!-- TEXTO DEL CV ANONIMIZADO (INSPECCIÓN DE AUDITORÍA) -->
            <details style="margin-bottom: 1.5rem; background: #f8fafc; border: 1px solid var(--border); border-radius: var(--radius); padding: .75rem;">
                <summary style="font-size: .85rem; color: var(--muted); cursor: pointer;">🔍 Ver texto del CV tal como fue anonimizado en local</summary>
                <pre style="margin-top: .75rem; white-space: pre-wrap; font-size: .8rem; background: #ffffff; padding: .75rem; border: 1px solid var(--border); border-radius: 4px;"><?= e($review['cv_text_anonymized']) ?></pre>
            </details>

            <?php if (!$isApproved): ?>
                <button type="submit" class="button" style="background: #16a34a; font-size: 1rem; padding: .75rem 1.5rem;">
                    ✓ <?= e(__('ai_approve_and_send')) ?>
                </button>
            <?php endif; ?>
        </form>
    </div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(360px, 1fr)); gap: 1.5rem;">
    
    <!-- SOLICITAR NUEVO ANÁLISIS DE CANDIDATO -->
    <section class="card">
        <h2 style="font-size: 1.15rem; margin-top: 0; margin-bottom: 1rem;">🚀 <?= e(__('ai_request_analysis')) ?></h2>
        
        <form action="<?= base_url('ai/request') ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="form-group">
                <label for="candidate_id">Seleccionar Candidato Asignado</label>
                <select id="candidate_id" name="candidate_id" required>
                    <option value="">-- Elige un candidato --</option>
                    <?php foreach ($candidates as $cand): ?>
                        <option value="<?= $cand['id'] ?>">
                            <?= e($cand['name']) ?> (<?= e($cand['email']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <p style="font-size: .85rem; color: var(--muted); margin-bottom: 1rem;">
                El sistema extraerá los datos del CV digital del candidato, los anonimizará en el servidor y generará un borrador de informe para tu supervisión.
            </p>

            <button type="submit" class="button">Ejecutar Análisis Ético</button>
        </form>
    </section>

    <!-- HISTORIAL DE REVISIONES -->
    <section class="card">
        <h2 style="font-size: 1.15rem; margin-top: 0; margin-bottom: 1rem;">📑 Revisiones Realizadas</h2>

        <?php if (empty($allReviews)): ?>
            <p style="color: var(--muted); font-size: .9rem;">No hay informes de IA generados aún.</p>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: .75rem;">
                <?php foreach ($allReviews as $r): ?>
                    <div style="padding: .75rem; border: 1px solid var(--border); border-radius: var(--radius); background: #fafbfc; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <strong><?= e($r['candidate_name']) ?></strong>
                            <div style="font-size: .8rem; color: var(--muted);">Orientador: <?= e($r['orientador_name']) ?> · <?= e(format_date($r['created_at'])) ?></div>
                            <span class="badge <?= $r['status'] === 'approved_to_candidate' ? 'badge-success' : 'badge-warning' ?>" style="font-size: .7rem;">
                                <?= $r['status'] === 'approved_to_candidate' ? 'Aprobado' : 'Borrador' ?>
                            </span>
                        </div>
                        <a href="<?= base_url('ai/review?id=' . $r['id']) ?>" class="button button-sm button-secondary">
                            Ver / Editar →
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
