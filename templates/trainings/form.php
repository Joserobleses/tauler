<?php
declare(strict_types=1);
$pageTitle = isset($training) && $training ? __('training_edit') : __('training_new');
require dirname(__DIR__) . '/partials/header.php';
$isEdit = isset($training) && $training;
$action = $isEdit ? base_url('trainings/update?id=' . (int)$training['id']) : base_url('trainings/store');
?>

<h1><?= e($pageTitle) ?></h1>

<form action="<?= e($action) ?>" method="POST" style="max-width: 900px;">
    <?= csrf_field() ?>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1rem;">
        <div>
            <label for="course_name"><?= e(__('training_course_name')) ?> *</label>
            <input type="text" id="course_name" name="course_name" value="<?= e($training['course_name'] ?? '') ?>" required>
        </div>
        <div>
            <label for="organism"><?= e(__('training_organism')) ?> *</label>
            <input type="text" id="organism" name="organism" value="<?= e($training['organism'] ?? '') ?>" required>
        </div>
        <div>
            <label for="modality"><?= e(__('training_modality')) ?></label>
            <select id="modality" name="modality">
                <?= select_options('training_modality', $training['modality'] ?? '') ?>
            </select>
        </div>
        <div>
            <label for="reference"><?= e(__('training_reference')) ?></label>
            <input type="text" id="reference" name="reference" value="<?= e($training['reference'] ?? '') ?>">
        </div>
        <div>
            <label for="location"><?= e(__('training_location')) ?></label>
            <input type="text" id="location" name="location" value="<?= e($training['location'] ?? '') ?>">
        </div>
        <div>
            <label for="schedule"><?= e(__('training_schedule')) ?></label>
            <input type="text" id="schedule" name="schedule" value="<?= e($training['schedule'] ?? '') ?>">
        </div>
        <div>
            <label for="start_date"><?= e(__('training_start_date')) ?></label>
            <input type="date" id="start_date" name="start_date" value="<?= e($training['start_date'] ?? '') ?>">
        </div>
        <div>
            <label for="end_date"><?= e(__('training_end_date')) ?></label>
            <input type="date" id="end_date" name="end_date" value="<?= e($training['end_date'] ?? '') ?>">
        </div>
        <div>
            <label for="status"><?= e(__('training_status')) ?></label>
            <select id="status" name="status">
                <?= select_options('training_status', $training['status'] ?? '') ?>
            </select>
        </div>
    </div>
    <div style="margin-top: 1rem;">
        <label for="notes"><?= e(__('training_notes')) ?></label>
        <textarea id="notes" name="notes" rows="5"><?= e($training['notes'] ?? '') ?></textarea>
    </div>
    <div style="margin-top: 1.25rem; display: flex; gap: .75rem;">
        <button type="submit" class="button primary"><?= e(__('training_save')) ?></button>
        <a href="<?= base_url('trainings') ?>" class="button"><?= e(__('training_back')) ?></a>
    </div>
</form>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>