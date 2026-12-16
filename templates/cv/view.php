<?php
declare(strict_types=1);

use App\Auth;
use App\CvService;
use App\Organization;

$user = Auth::user();
$userId = isset($_GET['user_id']) && Auth::isAdmin() ? (int)$_GET['user_id'] : (int)$user['id'];

$cv = CvService::getFullCV($userId);
$profile = $cv['profile'] ?? [];
$phone = trim((string)($profile['phone'] ?? $user['phone'] ?? ''));
$experiences = $cv['experiences'] ?? [];
$educations = $cv['educations'] ?? [];
$skills = $cv['skills'] ?? [];
$languages = $cv['languages'] ?? [];

$primaryColor = Organization::get('org_primary_color', '#1e40af');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV - <?= e($profile['name'] ?? $user['name']) ?></title>
    <style>
        :root {
            --cv-primary: <?= e($primaryColor) ?>;
            --cv-dark: #0f172a;
            --cv-muted: #475569;
            --cv-light: #f8fafc;
            --cv-border: #cbd5e1;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: #e2e8f0;
            color: var(--cv-dark);
            line-height: 1.45;
            padding: 2rem 1rem;
        }

        .no-print-bar {
            max-width: 900px;
            margin: 0 auto 1rem auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: .75rem 1.25rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.08);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .5rem 1rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: .875rem;
            text-decoration: none;
            cursor: pointer;
            border: none;
        }
        .btn-primary { background: var(--cv-primary); color: white; }
        .btn-secondary { background: #f1f5f9; color: var(--cv-dark); border: 1px solid var(--cv-border); }

        /* PÁGINA ÚNICA A4 DE CV */
        .cv-page {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            box-shadow: 0 4px 20px rgba(0,0,0,0.12);
            border-radius: 4px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 280px 1fr;
            min-height: 1100px;
        }

        /* BARRA LATERAL DEL CV */
        .cv-sidebar {
            background: #0f172a;
            color: #f8fafc;
            padding: 2rem 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1.75rem;
        }

        .cv-sidebar h2 {
            font-size: .875rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #93c5fd;
            border-bottom: 1px solid #334155;
            padding-bottom: .35rem;
            margin-bottom: .75rem;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: .5rem;
            font-size: .85rem;
            margin-bottom: .5rem;
            color: #e2e8f0;
            word-break: break-all;
        }
        .contact-item a { color: #93c5fd; text-decoration: none; }

        .skill-tag {
            display: inline-block;
            background: #1e293b;
            border: 1px solid #334155;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: .8rem;
            margin: 2px;
            color: #e2e8f0;
        }

        .lang-item {
            display: flex;
            justify-content: space-between;
            font-size: .85rem;
            margin-bottom: .4rem;
            color: #e2e8f0;
        }

        /* COLUMNA PRINCIPAL */
        .cv-main {
            padding: 2.25rem 2rem;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .cv-header h1 {
            font-size: 2rem;
            font-weight: 800;
            color: var(--cv-primary);
            line-height: 1.1;
            margin-bottom: .35rem;
        }
        .cv-header .headline {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--cv-muted);
            margin-bottom: .75rem;
        }
        .cv-header .summary {
            font-size: .925rem;
            color: var(--cv-dark);
            line-height: 1.5;
        }

        .section-title {
            font-size: 1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--cv-primary);
            border-bottom: 2px solid var(--cv-primary);
            padding-bottom: .25rem;
            margin-bottom: .85rem;
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .timeline-item {
            margin-bottom: 1.15rem;
            position: relative;
        }
        .timeline-header {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: .5rem;
            flex-wrap: wrap;
        }
        .timeline-title {
            font-size: .975rem;
            font-weight: 700;
            color: var(--cv-dark);
        }
        .timeline-subtitle {
            font-size: .9rem;
            font-weight: 600;
            color: var(--cv-muted);
        }
        .timeline-date {
            font-size: .8rem;
            font-weight: 600;
            color: var(--cv-muted);
            background: #f1f5f9;
            padding: 2px 6px;
            border-radius: 4px;
        }
        .timeline-desc {
            font-size: .875rem;
            color: #334155;
            margin-top: .3rem;
            line-height: 1.4;
        }

        /* MEDIA PRINT (A4 PERFECTO) */
        @media print {
            body { background: white; padding: 0; }
            .no-print-bar { display: none !important; }
            .cv-page {
                box-shadow: none;
                max-width: 100%;
                width: 100%;
                min-height: 100vh;
            }
            @page { margin: 0; size: A4 portrait; }
        }
    </style>
</head>
<body>

    <div class="no-print-bar">
        <div>
            <strong>CV Digital de 1 Página</strong> — Listo para descargar o imprimir
        </div>
        <div style="display: flex; gap: .5rem;">
            <a href="<?= base_url('cv') ?>" class="btn btn-secondary">✏️ Editar CV</a>
            <button type="button" data-print class="btn btn-primary">🖨️ Imprimir / Guardar PDF</button>
        </div>
    </div>

    <div class="cv-page">
        <!-- SIDEBAR -->
        <aside class="cv-sidebar">
            <section>
                <h2>Contacto</h2>
                <div class="contact-item">📧 <?= e($profile['email'] ?? $user['email']) ?></div>
                <?php if ($phone !== ''): ?>
                    <div class="contact-item">📞 <?= e($phone) ?></div>
                <?php endif; ?>
                <?php if (!empty($profile['location'])): ?>
                    <div class="contact-item">📍 <?= e($profile['location']) ?></div>
                <?php endif; ?>
                <?php if (!empty($profile['linkedin_url'])): ?>
                    <div class="contact-item">🔗 <a href="<?= e($profile['linkedin_url']) ?>" target="_blank">LinkedIn</a></div>
                <?php endif; ?>
                <?php if (!empty($profile['website_url'])): ?>
                    <div class="contact-item">🌐 <a href="<?= e($profile['website_url']) ?>" target="_blank">Web</a></div>
                <?php endif; ?>
            </section>

            <?php if (!empty($skills)): ?>
            <section>
                <h2>Competencias</h2>
                <div style="display: flex; flex-wrap: wrap;">
                    <?php foreach ($skills as $sk): ?>
                        <span class="skill-tag"><?= e($sk['skill_name']) ?></span>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>

            <?php if (!empty($languages)): ?>
            <section>
                <h2>Idiomas</h2>
                <?php foreach ($languages as $lg): ?>
                    <div class="lang-item">
                        <span><?= e($lg['language_name']) ?></span>
                        <span style="color: #93c5fd; font-weight: 600;"><?= e($lg['proficiency']) ?></span>
                    </div>
                <?php endforeach; ?>
            </section>
            <?php endif; ?>

            <?php if (!empty($profile['driving_license']) || !empty($profile['availability'])): ?>
            <section>
                <h2>Información Adicional</h2>
                <?php if (!empty($profile['driving_license'])): ?>
                    <div class="contact-item">🚗 Carnet: <?= e($profile['driving_license']) ?></div>
                <?php endif; ?>
                <?php if (!empty($profile['availability'])): ?>
                    <div class="contact-item">⏱️ Disp: <?= e($profile['availability']) ?></div>
                <?php endif; ?>
            </section>
            <?php endif; ?>
        </aside>

        <!-- MAIN -->
        <main class="cv-main">
            <header class="cv-header">
                <h1><?= e($profile['name'] ?? $user['name']) ?></h1>
                <?php if (!empty($profile['headline'])): ?>
                    <div class="headline"><?= e($profile['headline']) ?></div>
                <?php endif; ?>
                <?php if (!empty($profile['summary'])): ?>
                    <p class="summary"><?= nl2br(e($profile['summary'])) ?></p>
                <?php endif; ?>
            </header>

            <!-- EXPERIENCIA -->
            <?php if (!empty($experiences)): ?>
            <section>
                <h2 class="section-title">💼 Experiencia Laboral</h2>
                <?php foreach ($experiences as $exp): ?>
                    <article class="timeline-item">
                        <div class="timeline-header">
                            <div>
                                <span class="timeline-title"><?= e($exp['position']) ?></span>
                                <span class="timeline-subtitle"> · <?= e($exp['company']) ?></span>
                            </div>
                            <span class="timeline-date">
                                <?= e(format_date($exp['start_date'])) ?> — <?= $exp['is_current'] ? 'Actual' : e(format_date($exp['end_date'])) ?>
                            </span>
                        </div>
                        <?php if (!empty($exp['description'])): ?>
                            <p class="timeline-desc"><?= nl2br(e($exp['description'])) ?></p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </section>
            <?php endif; ?>

            <!-- EDUCACIÓN -->
            <?php if (!empty($educations)): ?>
            <section>
                <h2 class="section-title">🎓 Formación Académica</h2>
                <?php foreach ($educations as $edu): ?>
                    <article class="timeline-item">
                        <div class="timeline-header">
                            <div>
                                <span class="timeline-title"><?= e($edu['degree']) ?></span>
                                <?php if (!empty($edu['field_of_study'])): ?>
                                    <span class="timeline-subtitle"> (<?= e($edu['field_of_study']) ?>)</span>
                                <?php endif; ?>
                                <div style="font-size: .875rem; color: var(--cv-muted);"><?= e($edu['institution']) ?></div>
                            </div>
                            <span class="timeline-date">
                                <?= e(format_date($edu['start_date'])) ?> — <?= $edu['is_current'] ? 'En curso' : e(format_date($edu['end_date'])) ?>
                            </span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
            <?php endif; ?>
        </main>
    </div>

    <script nonce="<?= e(csp_nonce()) ?>">
        document.querySelectorAll('[data-print]').forEach(function (button) {
            button.addEventListener('click', function (event) {
                event.preventDefault();
                window.print();
            });
        });
    </script>
</body>
</html>
