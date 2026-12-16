<?php
declare(strict_types=1);

use App\Auth;
use App\CvService;

$pageTitle = __('video_cv_title');
require dirname(__DIR__) . '/partials/header.php';

$user = Auth::user();
$isAdmin = Auth::isAdmin();
$targetUserId = isset($_GET['user_id']) && $isAdmin ? (int)$_GET['user_id'] : (int)$user['id'];

$videoCvs = CvService::getVideoCVs($targetUserId);
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 style="margin-bottom: .25rem;"><?= e($pageTitle) ?></h1>
        <p style="color: var(--muted);"><?= e(__('video_cv_subtitle')) ?></p>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(360px, 1fr)); gap: 1.5rem;">
    
    <!-- REGISTRO DE NUEVA VERSIÓN DE VIDEO CV -->
    <section class="card">
        <h2 style="font-size: 1.15rem; margin-top: 0; margin-bottom: 1rem;">🎥 <?= e(__('video_cv_new')) ?></h2>
        
        <div style="background: #eff6ff; border: 1px solid #bfdbfe; padding: .85rem; border-radius: var(--radius); margin-bottom: 1.25rem; font-size: .875rem; color: #1e40af;">
            💡 <strong>Consejos para tu Video CV (máx 5 minutos):</strong>
            <ul style="margin-left: 1.25rem; margin-top: .35rem;">
                <li>Presentación breve: quién eres y tu titular profesional (30s).</li>
                <li>Experiencia y logros clave cuantificables (2 min).</li>
                <li>Por qué eres el candidato idóneo y tus valores (1 min).</li>
                <li>Llamada a la acción clara y despedida profesional (30s).</li>
            </ul>
        </div>

        <form action="<?= base_url('video-cv/store') ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="form-group">
                <label for="title">Título de la Versión</label>
                <input type="text" id="title" name="title" placeholder="Ej. Video CV 2026 - Especialista Comercial" required>
            </div>

            <div class="form-group">
                <label for="video_type">Tipo de Vídeo</label>
                <select id="video_type" name="video_type">
                    <option value="youtube" selected><?= e(__('video_cv_type_youtube')) ?></option>
                    <option value="local"><?= e(__('video_cv_type_local')) ?></option>
                </select>
            </div>

            <div class="form-group">
                <label for="video_url">Enlace del Vídeo (YouTube / Vimeo)</label>
                <input type="url" id="video_url" name="video_url" placeholder="https://www.youtube.com/watch?v=XXXX o https://youtu.be/XXXX" required>
                <small style="color: var(--muted); font-size: .8rem;">Recomendación: En YouTube, sube el vídeo con visibilidad 'No listado' / 'Unlisted' para total privacidad.</small>
            </div>

            <div class="form-group">
                <label for="candidate_notes">Notas personales para el orientador</label>
                <textarea id="candidate_notes" name="candidate_notes" rows="2" placeholder="Aspectos que te gustaría que tu orientador revise o mejore..."></textarea>
            </div>

            <button type="submit" class="button">Publicar Video CV</button>
        </form>
    </section>

    <!-- HISTORIAL DE VERSIONES Y FEEDBACK -->
    <section class="card">
        <h2 style="font-size: 1.15rem; margin-top: 0; margin-bottom: 1rem;">📑 Versiones de Video CV</h2>

        <?php if (empty($videoCvs)): ?>
            <p style="color: var(--muted); font-size: .9rem;">Todavía no has registrado ninguna versión de Video CV. Puedes grabar tu presentación en YouTube de forma oculta y pegar aquí el enlace.</p>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <?php foreach ($videoCvs as $v): ?>
                    <div style="border: 1px solid var(--border); border-radius: var(--radius); padding: 1rem; background: #fafbfc;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: .75rem;">
                            <strong style="font-size: 1rem; color: var(--primary);">
                                Versión <?= $v['version_number'] ?>: <?= e($v['title']) ?>
                            </strong>
                            <span style="font-size: .8rem; color: var(--muted);"><?= e(format_datetime($v['created_at'])) ?></span>
                        </div>

                        <!-- REPRODUCTOR EMBEBIDO -->
                        <?php
                        $ytUrl = $v['video_url'] ?? '';
                        $embedUrl = '';
                        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $ytUrl, $match)) {
                            $embedUrl = 'https://www.youtube-nocookie.com/embed/' . $match[1];
                        }
                        ?>

                        <?php if ($embedUrl): ?>
                            <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 8px; margin-bottom: .75rem; background: #000;">
                                <iframe src="<?= e($embedUrl) ?>" style="position: absolute; top:0; left: 0; width: 100%; height: 100%; border:0;" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            </div>
                        <?php elseif (!empty($ytUrl)): ?>
                            <p style="margin-bottom: .75rem;">
                                <a href="<?= e($ytUrl) ?>" target="_blank" rel="noopener" class="button button-sm button-secondary">
                                    ▶️ Ver Vídeo en enlace externo
                                </a>
                            </p>
                        <?php endif; ?>

                        <?php if (!empty($v['candidate_notes'])): ?>
                            <p style="font-size: .85rem; color: var(--muted); margin-bottom: .5rem;">
                                <strong>Notas:</strong> <?= e($v['candidate_notes']) ?>
                            </p>
                        <?php endif; ?>

                        <!-- FEEDBACK DEL ORIENTADOR -->
                        <div style="background: #f0fdf4; border: 1px solid #bbf7d0; padding: .75rem; border-radius: 6px; margin-top: .5rem;">
                            <strong style="font-size: .85rem; color: #166534;">💬 Feedback del Orientador:</strong>
                            <?php if (!empty($v['counselor_feedback'])): ?>
                                <p style="font-size: .875rem; color: #14532d; margin-top: .25rem;"><?= nl2br(e($v['counselor_feedback'])) ?></p>
                            <?php else: ?>
                                <p style="font-size: .8rem; color: #15803d; margin-top: .25rem; font-style: italic;">Pendiente de valoración por el orientador.</p>
                            <?php endif; ?>

                            <?php if ($isAdmin): ?>
                                <form action="<?= base_url('video-cv/feedback?id=' . $v['id']) ?>" method="post" style="margin-top: .5rem;">
                                    <?= csrf_field() ?>
                                    <textarea name="counselor_feedback" rows="2" placeholder="Escribe tu valoración y consejos para mejorar la expresión o contenido..." style="font-size:.85rem;"><?= e($v['counselor_feedback'] ?? '') ?></textarea>
                                    <button type="submit" class="button button-sm" style="margin-top:.35rem;"><?= e(__('video_cv_add_feedback')) ?></button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
