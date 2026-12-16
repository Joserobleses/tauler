<?php
declare(strict_types=1);

use App\Auth;

$pageTitle = !empty($sponsor) ? 'Editar Patrocinador' : __('sponsors_new');
require dirname(__DIR__) . '/partials/header.php';

$isEdit = !empty($sponsor);
$formAction = $isEdit ? base_url('sponsors/update?id=' . $sponsor['id']) : base_url('sponsors/store');
?>

<div style="max-width: 600px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h1 style="margin: 0; font-size: 1.5rem;"><?= e($pageTitle) ?></h1>
        <a href="<?= base_url('sponsors') ?>" class="button button-secondary">← Volver</a>
    </div>

    <form action="<?= $formAction ?>" method="post" class="card">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="name">Nombre de la Entidad / Patrocinador *</label>
            <input type="text" id="name" name="name" value="<?= e($sponsor['name'] ?? '') ?>" placeholder="Ej. Fundación Laboral / Empresa X" required>
        </div>

        <div class="form-group">
            <label for="logo_url">URL del Logo (Imagen)</label>
            <input type="url" id="logo_url" name="logo_url" value="<?= e($sponsor['logo_url'] ?? '') ?>" placeholder="https://ejemplo.com/logo.png">
        </div>

        <div class="form-group">
            <label for="website_url">Sitio Web Oficial</label>
            <input type="url" id="website_url" name="website_url" value="<?= e($sponsor['website_url'] ?? '') ?>" placeholder="https://fundacionlaboral.org">
        </div>

        <div class="form-group">
            <label for="description">Descripción / Convenio</label>
            <textarea id="description" name="description" rows="2" placeholder="Detalles de la colaboración o patrocinio..."><?= e($sponsor['description'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label for="sort_order">Orden de Visualización</label>
            <input type="number" id="sort_order" name="sort_order" value="<?= (int)($sponsor['sort_order'] ?? 0) ?>">
        </div>

        <div class="form-group">
            <label style="font-weight: 500; font-size: .875rem;">
                <input type="checkbox" name="is_active" value="1" <?= (!isset($sponsor) || !empty($sponsor['is_active'])) ? 'checked' : '' ?>>
                Visible en el panel público
            </label>
        </div>

        <button type="submit" class="button"><?= $isEdit ? 'Guardar Cambios' : 'Guardar Patrocinador' ?></button>
    </form>
</div>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
