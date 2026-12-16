<?php
declare(strict_types=1);

use App\Auth;

$pageTitle = !empty($platform) ? 'Editar Plataforma' : __('platforms_new');
require dirname(__DIR__) . '/partials/header.php';

$isEdit = !empty($platform);
$formAction = $isEdit ? base_url('platforms/update?id=' . $platform['id']) : base_url('platforms/store');

$nameVal = $platform['platform_name'] ?? $_GET['name'] ?? '';
$urlVal = $platform['website_url'] ?? $_GET['url'] ?? '';
$catVal = $platform['category'] ?? $_GET['cat'] ?? 'general';
$apiVal = $platform['api_docs_url'] ?? $_GET['api'] ?? '';
?>

<div style="max-width: 650px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h1 style="margin: 0; font-size: 1.5rem;"><?= e($pageTitle) ?></h1>
        <a href="<?= base_url('platforms') ?>" class="button button-secondary">← Volver</a>
    </div>

    <form action="<?= $formAction ?>" method="post" class="card">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="platform_name">Nombre de la Plataforma *</label>
            <input type="text" id="platform_name" name="platform_name" value="<?= e($nameVal) ?>" placeholder="Ej. InfoJobs, LinkedIn, Tecnoempleo" required>
        </div>

        <div class="form-group">
            <label for="website_url">URL del Portal / Login *</label>
            <input type="url" id="website_url" name="website_url" value="<?= e($urlVal) ?>" placeholder="https://www.infojobs.net" required>
        </div>

        <div class="form-group">
            <label for="username">Usuario / Email de Acceso</label>
            <input type="text" id="username" name="username" value="<?= e($platform['username'] ?? '') ?>" placeholder="mi_usuario@correo.com">
        </div>

        <div class="form-group">
            <label for="password">Contraseña (Se guardará cifrada con AES-256-CBC)</label>
            <input type="password" id="password" name="password" value="<?= e($platform['decrypted_password'] ?? '') ?>" placeholder="Introduce tu contraseña">
            <small style="color: var(--muted); font-size: .8rem;">Tus claves se cifran en la base de datos y solo son accesibles desde tu cuenta.</small>
        </div>

        <div class="form-group">
            <label for="category">Categoría</label>
            <select id="category" name="category">
                <option value="general" <?= $catVal === 'general' ? 'selected' : '' ?>>Generalista</option>
                <option value="profesional" <?= $catVal === 'profesional' ? 'selected' : '' ?>>Red Profesional (LinkedIn, Xing)</option>
                <option value="it_tecnologia" <?= $catVal === 'it_tecnologia' ? 'selected' : '' ?>>IT / Tecnología</option>
                <option value="publico" <?= $catVal === 'publico' ? 'selected' : '' ?>>Empleo Público (SEPE, SOC, Ayuntamientos)</option>
                <option value="hosteleria_turismo" <?= $catVal === 'hosteleria_turismo' ? 'selected' : '' ?>>Hostelería / Turismo</option>
                <option value="servicios_comercio" <?= $catVal === 'servicios_comercio' ? 'selected' : '' ?>>Comercio y Servicios</option>
            </select>
        </div>

        <div class="form-group">
            <label for="api_docs_url">URL de API Pública (Opcional)</label>
            <input type="url" id="api_docs_url" name="api_docs_url" value="<?= e($apiVal) ?>" placeholder="https://developer.portal.com">
        </div>

        <div class="form-group">
            <label for="notes">Notas o Recordatorios</label>
            <textarea id="notes" name="notes" rows="2" placeholder="Ej. Renovación de alerta cada lunes..."><?= e($platform['notes'] ?? '') ?></textarea>
        </div>

        <button type="submit" class="button"><?= $isEdit ? 'Guardar Cambios' : 'Guardar Plataforma' ?></button>
    </form>
</div>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
