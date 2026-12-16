<?php
declare(strict_types=1);
$pageTitle = isset($app) && $app ? __('self_app_edit') : __('self_app_new');
require dirname(__DIR__) . '/partials/header.php';
$isEdit = isset($app) && $app;
$action = $isEdit ? base_url('self-applications/update?id=' . (int)$app['id']) : base_url('self-applications/store');
?>

<h1><?= e($pageTitle) ?></h1>

<form action="<?= e($action) ?>" method="POST" style="max-width: 900px;">
    <?= csrf_field() ?>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1rem;">
        <div>
            <label for="company"><?= e(__('self_app_company')) ?> *</label>
            <input type="text" id="company" name="company" value="<?= e($app['company'] ?? '') ?>" required>
        </div>
        <div>
            <label for="position_area"><?= e(__('self_app_position_area')) ?> *</label>
            <input type="text" id="position_area" name="position_area" value="<?= e($app['position_area'] ?? '') ?>" required>
        </div>
        <div>
            <label for="submission_method"><?= e(__('self_app_submission_method')) ?></label>
            <select id="submission_method" name="submission_method">
                <?= select_options('self_app_method', $app['submission_method'] ?? '') ?>
            </select>
        </div>
        <div>
            <label for="reference"><?= e(__('self_app_reference')) ?></label>
            <input type="text" id="reference" name="reference" value="<?= e($app['reference'] ?? '') ?>">
        </div>
        <div>
            <label for="location"><?= e(__('self_app_location')) ?></label>
            <input type="text" id="location" name="location" value="<?= e($app['location'] ?? '') ?>">
        </div>
        <div>
            <label for="submission_date"><?= e(__('self_app_submission_date')) ?></label>
            <input type="date" id="submission_date" name="submission_date" value="<?= e($app['submission_date'] ?? '') ?>">
        </div>
        <div>
            <label for="status"><?= e(__('self_app_status')) ?></label>
            <select id="status" name="status">
                <?= select_options('self_app_status', $app['status'] ?? '') ?>
            </select>
        </div>
    </div>
    <div style="margin-top: 1rem;">
        <label for="notes"><?= e(__('self_app_notes')) ?></label>
        <textarea id="notes" name="notes" rows="5"><?= e($app['notes'] ?? '') ?></textarea>
    </div>
    <div style="margin-top: 1.25rem; display: flex; gap: .75rem;">
        <button type="submit" class="button primary"><?= e(__('self_app_save')) ?></button>
        <a href="<?= base_url('self-applications') ?>" class="button"><?= e(__('self_app_back')) ?></a>
    </div>
</form>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>