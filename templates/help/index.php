<?php
declare(strict_types=1);

use App\Auth;
use App\Organization;

$pageTitle = __('menu_help') . ' - Centro de Ayuda y Guía de Uso';
require dirname(__DIR__) . '/partials/header.php';

$user = Auth::user();
$orgName = Organization::get('org_name', 'Tauler de Selecció Professional');
?>

<div style="max-width: 960px; margin: 0 auto;">
    <div style="margin-bottom: 2rem;">
        <h1>❓ <?= e(__('menu_help')) ?></h1>
        <p style="color: var(--muted); font-size: 1.05rem; margin-top: .35rem;">
            Guía completa de funcionamiento y buenas prácticas de <?= e($orgName) ?>.
        </p>
    </div>

    <!-- SECCIÓN 1: BÚSQUEDA Y CV DIGITAL -->
    <div class="card" style="margin-bottom: 1.5rem;">
        <h2 style="font-size: 1.25rem; color: var(--primary); margin-bottom: .75rem;">
            📄 1. Currículum Vitae Digital (1 Página) y Video CV
        </h2>
        <div style="font-size: .9375rem; line-height: 1.7; color: var(--text);">
            <p>
                <strong>CV Digital en 1 Página:</strong> Accede a <a href="<?= base_url('cv') ?>">CV Digital</a> para completar tu perfil, experiencia laboral, formación, competencias e idiomas. Diseñado específicamente para ajustarse al formato estándar internacional A4 en una sola página optimizada. Puedes previsualizarlo e imprimirlo o guardarlo como PDF con el botón <em>Imprimir / Guardar PDF</em>.
            </p>
            <p style="margin-top: .5rem;">
                <strong>Video Currículum:</strong> En <a href="<?= base_url('video-cv') ?>">Video Currículum</a> puedes publicar tu video presentación (máximo 5 minutos) mediante enlace no listado de YouTube o subiendo directamente un archivo de video local (MP4/WebM). Dispone de control de versiones y espacio para que tu orientador laboral te deje feedback constructivo.
            </p>
        </div>
    </div>

    <!-- SECCIÓN 2: COMUNICACIÓN Y MEET CON PIZARRA -->
    <div class="card" style="margin-bottom: 1.5rem;">
        <h2 style="font-size: 1.25rem; color: #0284c7; margin-bottom: .75rem;">
            📹 2. Videollamadas Jitsi Meet y Pizarra Interactiva
        </h2>
        <div style="font-size: .9375rem; line-height: 1.7; color: var(--text);">
            <p>
                Desde la sección <a href="<?= base_url('meet') ?>">Videollamadas</a> puedes crear o unirte a salas virtuales seguras de orientación individual o grupal.
            </p>
            <ul style="padding-left: 1.25rem; margin-top: .5rem; display: flex; flex-direction: column; gap: .35rem;">
                <li><strong>Videoconferencia fluida:</strong> Sin necesidad de instalar programas adicionales; funciona directamente en el navegador.</li>
                <li><strong>Pizarra Digital Colaborativa:</strong> Dibuja esquemas de orientación, notas de entrevistas o mapas conceptuales en tiempo real junto a tu orientador.</li>
                <li><strong>Compartir Pantalla:</strong> Para revisar ofertas, CVs o portales de empleo de forma simultánea.</li>
            </ul>
        </div>
    </div>

    <!-- SECCIÓN 3: COPILOTO IA ÉTICO -->
    <div class="card" style="margin-bottom: 1.5rem;">
        <h2 style="font-size: 1.25rem; color: #7c3aed; margin-bottom: .75rem;">
            🤖 3. Copiloto IA Ético y Cumplimiento EU AI Act
        </h2>
        <div style="font-size: .9375rem; line-height: 1.7; color: var(--text);">
            <p>
                La plataforma incorpora un motor de asistencia en orientación laboral basado en inteligencia artificial ética:
            </p>
            <div style="background: #fdf4ff; border-left: 4px solid #a855f7; padding: 1rem; border-radius: 0 var(--radius) var(--radius) 0; margin-top: .5rem;">
                <p><strong>🛡️ Anonimización Previa:</strong> Antes de procesar cualquier análisis de CV o adecuación a ofertas, el sistema ofusca automáticamente nombres, DNIs, teléfonos y direcciones para proteger la privacidad.</p>
                <p style="margin-top: .4rem;"><strong>👤 Supervisión Humana Garantizada:</strong> Los análisis de la IA no se entregan directamente al candidato; primero pasan a la bandeja de revisión del orientador (<a href="<?= base_url('ai/review') ?>">Revisión IA</a>), quien valida, corrige y complementa el informe antes de enviarlo.</p>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 4: PLATAFORMAS Y GESTIÓN DE CREDENCIALES -->
    <div class="card" style="margin-bottom: 1.5rem;">
        <h2 style="font-size: 1.25rem; color: #059669; margin-bottom: .75rem;">
            🔑 4. Gestor de Plataformas de Empleo y Cifrado
        </h2>
        <div style="font-size: .9375rem; line-height: 1.7; color: var(--text);">
            <p>
                En <a href="<?= base_url('platforms') ?>">Plataformas de Empleo</a> puedes guardar tus usuarios y contraseñas de portales como InfoJobs, LinkedIn, Tecnoempleo, FeinaActiva, etc.
            </p>
            <p style="margin-top: .5rem;">
                Todas las contraseñas se almacenan mediante <strong>cifrado simétrico AES-256-CBC</strong> con clave secreta del servidor. Solo se descifran en tu pantalla cuando pulsas el botón de visualizar.
            </p>
        </div>
    </div>

    <!-- SECCIÓN 5: AGENDA, GEOLOCALIZACIÓN Y CITAS -->
    <div class="card" style="margin-bottom: 1.5rem;">
        <h2 style="font-size: 1.25rem; color: #ea580c; margin-bottom: .75rem;">
            📅 5. Agenda de Citas y Mapa Interactivo (OpenStreetMap)
        </h2>
        <div style="font-size: .9375rem; line-height: 1.7; color: var(--text);">
            <p>
                En la sección <a href="<?= base_url('calendar') ?>">Agenda</a> y creación de citas dispones de un mapa interactivo con OpenStreetMap y Leaflet.
            </p>
            <ul style="padding-left: 1.25rem; margin-top: .5rem; display: flex; flex-direction: column; gap: .35rem;">
                <li>Haz clic en cualquier punto del mapa para fijar las coordenadas exactas y geolocalizar la entrevista o sesión presencial.</li>
                <li>Los enlaces de videollamada permiten unirse en un solo clic a la sala virtual programada.</li>
            </ul>
        </div>
    </div>

    <!-- SECCIÓN 6: ACCESIBILIDAD Y PRIVACIDAD -->
    <div class="card" style="margin-bottom: 1.5rem;">
        <h2 style="font-size: 1.25rem; color: var(--text); margin-bottom: .75rem;">
            ♿ 6. Accesibilidad (WCAG 2.2 AA) y Copias de Seguridad
        </h2>
        <div style="font-size: .9375rem; line-height: 1.7; color: var(--text);">
            <p>
                Esta aplicación ha sido diseñada siguiendo las pautas de accesibilidad web <strong>WCAG 2.2 Nivel AA</strong>:
            </p>
            <ul style="padding-left: 1.25rem; margin-top: .5rem; display: flex; flex-direction: column; gap: .35rem;">
                <li>Navegación completa por teclado con enlace directo de salto al contenido principal (<em>Skip to content</em>).</li>
                <li>Contraste cromático adaptado y fuentes tipográficas legibles.</li>
                <li>Copias de seguridad completas y restauración de emergencia en <a href="<?= base_url('backups') ?>">Copias de Seguridad</a>.</li>
                <li>Derecho de acceso, exportación y supresión total de datos en <a href="<?= base_url('privacy') ?>">Privacidad y RGPD</a>.</li>
            </ul>
        </div>
    </div>
</div>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
