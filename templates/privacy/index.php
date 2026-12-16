<?php
declare(strict_types=1);

use App\Auth;
use App\Organization;

$pageTitle = __('menu_privacy') . ' - RGPD, AI Act y Derecho al Olvido';
require dirname(__DIR__) . '/partials/header.php';

$user = Auth::user();
$orgName = Organization::get('org_name', 'Tauler de Selecció Professional');
?>

<div style="max-width: 900px; margin: 0 auto;">
    <div style="margin-bottom: 2rem;">
        <h1 style="display:flex; align-items:center; gap:.55rem;"><?= app_icon('shield') ?> <?= e(__('menu_privacy')) ?></h1>
        <p style="color: var(--muted); font-size: .95rem; margin-top: .35rem;">
            Compromiso con la privacidad, el Reglamento General de Protección de Datos (RGPD) y el Reglamento Europeo de Inteligencia Artificial (EU AI Act).
        </p>
    </div>

    <!-- DECLARACIÓN DE DERECHOS Y PRIVACIDAD -->
    <div class="card" style="margin-bottom: 1.75rem;">
        <h2 style="font-size: 1.15rem; margin-bottom: 1rem; color: var(--text); display:flex; align-items:center; gap:.5rem;"><?= app_icon('clipboard') ?> Política de Privacidad y Tratamiento Ético</h2>
        
        <div style="display: flex; flex-direction: column; gap: 1rem; font-size: .9rem; color: var(--text); line-height: 1.7;">
            <p>
                En <strong><?= e($orgName) ?></strong> garantizamos la protección total de tus datos de carácter personal y tu derecho a la autodeterminación informativa conforme al Reglamento (UE) 2016/679 (RGPD) y la Ley Orgánica 3/2018 (LOPDGDD).
            </p>

            <div style="background: var(--surface-2); border-left: 2px solid var(--primary); padding: 1rem 1.1rem;">
                <h3 style="font-size: .95rem; margin-bottom: .5rem; display:flex; align-items:center; gap:.45rem;"><?= app_icon('search') ?> Principios fundamentales del sistema</h3>
                <ul style="padding-left: 1.25rem; display: flex; flex-direction: column; gap: .4rem;">
                    <li><strong>Anonimización y Seudonimización:</strong> Toda información sensible (DNI/NIE, teléfonos, direcciones particulares) es ofuscada automáticamente en local antes de cualquier interacción con modelos analíticos.</li>
                    <li><strong>Supervisión Humana Obligatoria (Human-in-the-Loop):</strong> Ninguna decisión ni evaluación de empleabilidad es tomada de forma 100% automatizada. Todo informe asistido por IA requiere la revisión, corrección y validación previa de un orientador profesional.</li>
                    <li><strong>Prohibición de Elaboración de Perfiles Discriminatorios:</strong> No se aplican algoritmos de sesgo por género, origen, edad, discapacidad ni situación socioeconómica.</li>
                    <li><strong>Auditoría Transparente:</strong> El sistema registra una traza inmutable de los análisis realizados para garantizar el cumplimiento del EU AI Act.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- DERECHO DE ACCESO Y PORTABILIDAD (ART. 15 Y 20 RGPD) -->
    <div class="card" style="margin-bottom: 1.75rem;">
        <h2 style="font-size: 1.15rem; margin-bottom: .75rem; color: var(--text); display:flex; align-items:center; gap:.5rem;"><?= app_icon('folder') ?> Derecho a la portabilidad de datos (Art. 20 RGPD)</h2>
        <p style="font-size: .9rem; color: var(--muted); margin-bottom: 1.25rem;">
            Puedes descargar en cualquier momento una copia íntegra de toda la información que has registrado en la plataforma en formatos abiertos interoperables (JSON y CSV).
        </p>

        <div style="display: flex; gap: .75rem; flex-wrap: wrap;">
            <a href="<?= base_url('export/json') ?>" class="button">
                <?= app_icon('download') ?> Descargar todo mi expediente (JSON)
            </a>
            <a href="<?= base_url('export/csv?type=jobs') ?>" class="button button-secondary">
                <?= app_icon('table') ?> Exportar ofertas (CSV)
            </a>
            <a href="<?= base_url('export/csv?type=trainings') ?>" class="button button-secondary">
                <?= app_icon('table') ?> Exportar formación (CSV)
            </a>
            <a href="<?= base_url('export/csv?type=self_apps') ?>" class="button button-secondary">
                <?= app_icon('table') ?> Exportar autocandidaturas (CSV)
            </a>
        </div>
    </div>

    <!-- REINICIO DE REGISTROS DE ACTIVIDAD -->
    <div class="card" style="margin-bottom: 1.75rem;">
        <h2 style="font-size: 1.15rem; margin-bottom: .75rem; color: var(--text); display:flex; align-items:center; gap:.5rem;"><?= app_icon('refresh') ?> Limpieza y reinicio de registros</h2>
        <p style="font-size: .9rem; color: var(--muted); margin-bottom: 1rem;">
            Si deseas vaciar tus registros de candidaturas, formaciones, autocandidaturas y citas para comenzar desde cero conservando tu cuenta y usuario activo:
        </p>

        <form action="<?= base_url('data/reset') ?>" method="POST" data-confirm="¿Confirmas que deseas vaciar todos tus registros de candidaturas, formaciones, citas y autocandidaturas? Tu cuenta de usuario permanecerá activa.">
            <?= csrf_field() ?>
            <button type="submit" class="button button-secondary" style="border-color: var(--accent); color: var(--warning);">
                <?= app_icon('alert') ?> Reiniciar registros de búsqueda
            </button>
        </form>
    </div>

    <!-- DERECHO AL OLVIDO / SUPRESIÓN (ART. 17 RGPD) -->
    <div class="card" style="border: 1px solid #E3C8BF; background: var(--surface);">
        <h2 style="font-size: 1.15rem; margin-bottom: .75rem; color: var(--error); display:flex; align-items:center; gap:.5rem;">
            <?= app_icon('alert') ?> <?= e(__('privacy_erasure_title')) ?>
        </h2>
        <p style="font-size: .9rem; color: var(--text-secondary); line-height: 1.65; margin-bottom: 1.25rem;">
            <?= e(__('privacy_erasure_desc')) ?>
        </p>

        <div style="background: var(--danger-bg); border: 1px dashed #D9B3A8; border-radius: var(--radius); padding: 1rem; margin-bottom: 1.25rem; font-size: .85rem; color: var(--error);">
            <strong style="display:flex; align-items:center; gap:.4rem;"><?= app_icon('alert') ?> Elementos que se destruirán de forma inmediata e irrecuperable:</strong>
            <ul style="margin-top: .5rem; padding-left: 1.25rem; display: flex; flex-direction: column; gap: .25rem;">
                <li>Tu cuenta de acceso y perfil de usuario.</li>
                <li>Currículum Vitae digital estructurado y Video Currículum (archivos locales y enlaces).</li>
                <li>Todos los archivos adjuntos, títulos, justificantes y cartas subidas.</li>
                <li>Historial de ofertas, formaciones, autocandidaturas y citas de agenda.</li>
                <li>Mensajes privados de chat y registros de orientaciones.</li>
                <li>Análisis éticos de IA y trazas asociadas.</li>
            </ul>
        </div>

        <?php if (Auth::isSuperAdmin()): ?>
            <div class="alert" style="background: var(--surface-2); color: var(--muted); border: 1px solid var(--border);">
                <?= app_icon('help') ?> La cuenta del Administrador Principal no puede ser eliminada mediante este autoservicio para proteger la continuidad de la plataforma.
            </div>
        <?php else: ?>
            <form action="<?= base_url('privacy/erasure') ?>" method="POST" data-confirm="<?= e(__('privacy_erasure_confirm')) ?>">
                <?= csrf_field() ?>
                <button type="submit" class="button button-danger" style="font-weight: 600; padding: .75rem 1.5rem;">
                    <?= app_icon('trash') ?> <?= e(__('privacy_erasure_btn')) ?>
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
