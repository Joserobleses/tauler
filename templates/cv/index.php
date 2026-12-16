<?php
declare(strict_types=1);

use App\Auth;
use App\CvService;

$pageTitle = __('cv_title');
require dirname(__DIR__) . '/partials/header.php';

$user = Auth::user();
$cv = CvService::getFullCV((int)$user['id']);
$profile = $cv['profile'] ?? [];
$experiences = $cv['experiences'] ?? [];
$educations = $cv['educations'] ?? [];
$skills = $cv['skills'] ?? [];
$languages = $cv['languages'] ?? [];
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 style="margin-bottom: .25rem;"><?= e($pageTitle) ?></h1>
        <p style="color: var(--muted);"><?= e(__('cv_subtitle')) ?></p>
    </div>
    <div class="toolbar" style="margin-bottom: 0;">
        <a href="<?= base_url('cv/view') ?>" target="_blank" class="button">
            👁️ <?= e(__('cv_view')) ?> (1 Pág)
        </a>
    </div>
</div>

<!-- DATOS BÁSICOS DEL PERFIL -->
<form action="<?= base_url('cv/profile/save') ?>" method="post" class="card">
    <?= csrf_field() ?>
    <h2 style="font-size: 1.15rem; margin-top: 0; margin-bottom: 1.25rem;">👤 Datos de Perfil y Encabezado</h2>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem;">
        <div class="form-group">
            <label for="name">Nombre Completo *</label>
            <input type="text" id="name" name="name" value="<?= e($user['name']) ?>" required>
        </div>

        <div class="form-group">
            <label for="phone">Teléfono de Contacto</label>
            <input type="text" id="phone" name="phone" value="<?= e($user['phone'] ?? '') ?>" placeholder="+34 600 000 000">
        </div>

        <div class="form-group">
            <label for="headline"><?= e(__('cv_headline')) ?></label>
            <input type="text" id="headline" name="headline" value="<?= e($profile['headline'] ?? '') ?>" placeholder="Ej. Especialista en Marketing Digital | Desarrollador Web">
        </div>

        <div class="form-group">
            <label for="location">Municipio / Residencia</label>
            <input type="text" id="location" name="location" value="<?= e($profile['location'] ?? '') ?>" placeholder="Ej. Barcelona, España">
        </div>

        <div class="form-group">
            <label for="linkedin_url">Perfil de LinkedIn</label>
            <input type="url" id="linkedin_url" name="linkedin_url" value="<?= e($profile['linkedin_url'] ?? '') ?>" placeholder="https://linkedin.com/in/usuario">
        </div>

        <div class="form-group">
            <label for="website_url">Web / Portafolio</label>
            <input type="url" id="website_url" name="website_url" value="<?= e($profile['website_url'] ?? '') ?>" placeholder="https://miportafolio.es">
        </div>

        <div class="form-group">
            <label for="driving_license"><?= e(__('cv_driving_license')) ?></label>
            <input type="text" id="driving_license" name="driving_license" value="<?= e($profile['driving_license'] ?? '') ?>" placeholder="Ej. B (Vehículo propio)">
        </div>

        <div class="form-group">
            <label for="availability"><?= e(__('cv_availability')) ?></label>
            <input type="text" id="availability" name="availability" value="<?= e($profile['availability'] ?? '') ?>" placeholder="Ej. Inmediata / Jornada Completa">
        </div>
    </div>

    <div class="form-group">
        <label for="summary"><?= e(__('cv_summary')) ?></label>
        <textarea id="summary" name="summary" rows="3" placeholder="Breve resumen de tu trayectoria, especialidad y principales fortalezas profesionales..."><?= e($profile['summary'] ?? '') ?></textarea>
    </div>

    <!-- CONSENTIMIENTO RGPD / AI ACT -->
    <div style="background: #f8fafc; border: 1px solid var(--border); padding: 1rem; border-radius: var(--radius); margin-bottom: 1.25rem;">
        <label style="display: flex; align-items: flex-start; gap: .75rem; cursor: pointer; font-weight: 500; font-size: .875rem;">
            <input type="checkbox" name="gdpr_ai_consent" value="1" <?= !empty($profile['gdpr_ai_consent']) ? 'checked' : '' ?> style="margin-top: 3px;">
            <span>
                <strong>Consentimiento RGPD & AI Act:</strong> <?= e(__('cv_gdpr_ai_consent')) ?>
            </span>
        </label>
    </div>

    <button type="submit" class="button">Guardar Datos de Perfil</button>
</form>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(420px, 1fr)); gap: 1.5rem;">
    
    <!-- EXPERIENCIA LABORAL -->
    <section class="card">
        <h2 style="font-size: 1.15rem; margin-top: 0; margin-bottom: 1rem;">💼 <?= e(__('cv_experiences')) ?></h2>

        <?php if (!empty($experiences)): ?>
            <div style="margin-bottom: 1.5rem; display: flex; flex-direction: column; gap: .75rem;">
                <?php foreach ($experiences as $exp): ?>
                    <div style="padding: .75rem; border: 1px solid var(--border); border-radius: var(--radius); background: #fafbfc; position: relative;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                            <div>
                                <strong style="font-size: .95rem; color: var(--primary);"><?= e($exp['position']) ?></strong>
                                <div style="font-weight: 600; font-size: .9rem;"><?= e($exp['company']) ?> <?= !empty($exp['location']) ? '· ' . e($exp['location']) : '' ?></div>
                                <div style="font-size: .8rem; color: var(--muted); margin-top: 2px;">
                                    <?= e(format_date($exp['start_date'])) ?> — <?= $exp['is_current'] ? 'Actualmente' : e(format_date($exp['end_date'])) ?>
                                </div>
                                <?php if (!empty($exp['description'])): ?>
                                    <p style="font-size: .85rem; margin-top: .4rem;"><?= nl2br(e($exp['description'])) ?></p>
                                <?php endif; ?>
                            </div>
                            <form action="<?= base_url('cv/experience/delete?id=' . $exp['id']) ?>" method="post" data-confirm="<?= e(__('confirm_delete_experience')) ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="link-button" style="font-size: .8rem; color: var(--error);">🗑️</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Formulario para agregar experiencia -->
        <details style="background: #f8fafc; border: 1px dashed var(--border); padding: 1rem; border-radius: var(--radius);">
            <summary style="font-weight: 600; cursor: pointer; color: var(--primary);">+ <?= e(__('cv_add_exp')) ?></summary>
            <form action="<?= base_url('cv/experience/save') ?>" method="post" style="margin-top: 1rem;">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="exp_position">Puesto / Cargo *</label>
                    <input type="text" id="exp_position" name="position" required placeholder="Ej. Responsable de Ventas">
                </div>
                <div class="form-group">
                    <label for="exp_company">Empresa *</label>
                    <input type="text" id="exp_company" name="company" required placeholder="Ej. ACME Corporation">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: .5rem;">
                    <div class="form-group">
                        <label for="exp_start_date">Fecha Inicio</label>
                        <input type="date" id="exp_start_date" name="start_date">
                    </div>
                    <div class="form-group">
                        <label for="exp_end_date">Fecha Fin</label>
                        <input type="date" id="exp_end_date" name="end_date">
                    </div>
                </div>
                <div class="form-group">
                    <label style="font-weight: 500; font-size: .85rem;">
                        <input type="checkbox" name="is_current" value="1"> Actualmente trabajando aquí
                    </label>
                </div>
                <div class="form-group">
                    <label for="exp_description">Descripción y Logros</label>
                    <textarea id="exp_description" name="description" rows="2" placeholder="Principales responsabilidades y logros..."></textarea>
                </div>
                <button type="submit" class="button button-sm">Añadir Experiencia</button>
            </form>
        </details>
    </section>

    <!-- EDUCACIÓN Y TITULACIONES -->
    <section class="card">
        <h2 style="font-size: 1.15rem; margin-top: 0; margin-bottom: 1rem;">🎓 <?= e(__('cv_education')) ?></h2>

        <?php if (!empty($educations)): ?>
            <div style="margin-bottom: 1.5rem; display: flex; flex-direction: column; gap: .75rem;">
                <?php foreach ($educations as $edu): ?>
                    <div style="padding: .75rem; border: 1px solid var(--border); border-radius: var(--radius); background: #fafbfc;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                            <div>
                                <strong style="font-size: .95rem; color: #0891b2;"><?= e($edu['degree']) ?></strong>
                                <?php if (!empty($edu['field_of_study'])): ?>
                                    <div style="font-size: .9rem; font-weight: 600;"><?= e($edu['field_of_study']) ?></div>
                                <?php endif; ?>
                                <div style="font-size: .85rem;"><?= e($edu['institution']) ?></div>
                                <div style="font-size: .8rem; color: var(--muted); margin-top: 2px;">
                                    <?= e(format_date($edu['start_date'])) ?> — <?= $edu['is_current'] ? 'En curso' : e(format_date($edu['end_date'])) ?>
                                </div>
                            </div>
                            <form action="<?= base_url('cv/education/delete?id=' . $edu['id']) ?>" method="post" data-confirm="<?= e(__('confirm_delete_education')) ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="link-button" style="font-size: .8rem; color: var(--error);">🗑️</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Formulario para agregar educación -->
        <details style="background: #f8fafc; border: 1px dashed var(--border); padding: 1rem; border-radius: var(--radius);">
            <summary style="font-weight: 600; cursor: pointer; color: var(--primary);">+ <?= e(__('cv_add_edu')) ?></summary>
            <form action="<?= base_url('cv/education/save') ?>" method="post" style="margin-top: 1rem;">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="edu_degree">Titulación / Grado *</label>
                    <input type="text" id="edu_degree" name="degree" required placeholder="Ej. Grado en Administración y Dirección de Empresas">
                </div>
                <div class="form-group">
                    <label for="edu_institution">Institución / Centro Educativo *</label>
                    <input type="text" id="edu_institution" name="institution" required placeholder="Ej. Universitat de Barcelona">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: .5rem;">
                    <div class="form-group">
                        <label for="edu_start_date">Fecha Inicio</label>
                        <input type="date" id="edu_start_date" name="start_date">
                    </div>
                    <div class="form-group">
                        <label for="edu_end_date">Fecha Fin</label>
                        <input type="date" id="edu_end_date" name="end_date">
                    </div>
                </div>
                <button type="submit" class="button button-sm">Añadir Formación</button>
            </form>
        </details>
    </section>

    <!-- COMPETENCIAS / HABILIDADES -->
    <section class="card">
        <h2 style="font-size: 1.15rem; margin-top: 0; margin-bottom: 1rem;">⚡ <?= e(__('cv_skills')) ?></h2>

        <div style="display: flex; gap: .5rem; flex-wrap: wrap; margin-bottom: 1.5rem;">
            <?php foreach ($skills as $sk): ?>
                <span class="badge badge-info" style="font-size: .85rem; padding: .35rem .75rem; display: inline-flex; align-items: center; gap: .4rem;">
                    <strong><?= e($sk['skill_name']) ?></strong> <span style="font-size: .75rem; opacity: .8;">(<?= e($sk['level']) ?>)</span>
                    <form action="<?= base_url('cv/skill/delete?id=' . $sk['id']) ?>" method="post" style="display: inline;">
                        <?= csrf_field() ?>
                        <button type="submit" aria-label="<?= e(__('cv_delete_skill')) ?>" style="background: none; border: none; color: inherit; cursor: pointer; font-size: .8rem;">&times;</button>
                    </form>
                </span>
            <?php endforeach; ?>
        </div>

        <form action="<?= base_url('cv/skill/save') ?>" method="post" style="display: flex; gap: .5rem; flex-wrap: wrap;">
            <?= csrf_field() ?>
            <label for="skill_name" class="sr-only"><?= e(__('cv_skills')) ?></label>
            <input type="text" id="skill_name" name="skill_name" placeholder="Ej. Excel avanzado, Python, Gestión de equipos" style="flex: 2; min-width: 180px;" required>
            <label for="skill_level" class="sr-only">Nivel</label>
            <select id="skill_level" name="level" style="flex: 1; min-width: 120px;">
                <option value="Básico">Básico</option>
                <option value="Intermedio" selected>Intermedio</option>
                <option value="Avanzado">Avanzado</option>
                <option value="Experto">Experto</option>
            </select>
            <button type="submit" class="button button-sm">+ Añadir</button>
        </form>
    </section>

    <!-- IDIOMAS -->
    <section class="card">
        <h2 style="font-size: 1.15rem; margin-top: 0; margin-bottom: 1rem;">🌐 <?= e(__('cv_languages')) ?></h2>

        <div style="display: flex; gap: .5rem; flex-wrap: wrap; margin-bottom: 1.5rem;">
            <?php foreach ($languages as $lg): ?>
                <span class="badge badge-success" style="font-size: .85rem; padding: .35rem .75rem; display: inline-flex; align-items: center; gap: .4rem;">
                    <strong><?= e($lg['language_name']) ?></strong> <span style="font-size: .75rem; opacity: .8;">(<?= e($lg['proficiency']) ?>)</span>
                    <form action="<?= base_url('cv/language/delete?id=' . $lg['id']) ?>" method="post" style="display: inline;">
                        <?= csrf_field() ?>
                        <button type="submit" aria-label="<?= e(__('cv_delete_language')) ?>" style="background: none; border: none; color: inherit; cursor: pointer; font-size: .8rem;">&times;</button>
                    </form>
                </span>
            <?php endforeach; ?>
        </div>

        <form action="<?= base_url('cv/language/save') ?>" method="post" style="display: flex; gap: .5rem; flex-wrap: wrap;">
            <?= csrf_field() ?>
            <label for="language_name" class="sr-only"><?= e(__('cv_languages')) ?></label>
            <input type="text" id="language_name" name="language_name" placeholder="Ej. Inglés, Francés, Català" style="flex: 2; min-width: 180px;" required>
            <label for="proficiency" class="sr-only">Nivel</label>
            <select id="proficiency" name="proficiency" style="flex: 1; min-width: 120px;">
                <option value="A1 / A2">A1 / A2</option>
                <option value="B1">B1</option>
                <option value="B2" selected>B2</option>
                <option value="C1 / C2">C1 / C2</option>
                <option value="Nativo">Nativo</option>
            </select>
            <button type="submit" class="button button-sm">+ Añadir</button>
        </form>
    </section>
</div>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
