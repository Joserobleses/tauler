<?php
declare(strict_types=1);

$pageTitle = isset($job) && $job ? __('jobs_edit') : __('jobs_new');

require dirname(__DIR__) . '/partials/header.php';

$isEdit = isset($job) && $job;

$action = $isEdit
    ? base_url('jobs/update?id=' . (int)$job['id'])
    : base_url('jobs/store');

$statuses = job_statuses();
?>

<h1><?= e($pageTitle) ?></h1>

<form action="<?= e($action) ?>" method="POST" style="max-width: 900px;">
    <?= csrf_field() ?>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1rem;">
        <div>
            <label for="position"><?= e(__('jobs_position')) ?> *</label>
            <input type="text"
                   id="position"
                   name="position"
                   value="<?= e($job['position'] ?? '') ?>"
                   required>
        </div>

        <div>
            <label for="company"><?= e(__('jobs_company')) ?> *</label>
            <input type="text"
                   id="company"
                   name="company"
                   value="<?= e($job['company'] ?? '') ?>"
                   required>
        </div>

        <div>
            <label for="portal_seen"><?= e(__('jobs_portal_seen')) ?></label>
            <input type="text"
                   id="portal_seen"
                   name="portal_seen"
                   value="<?= e($job['portal_seen'] ?? '') ?>">
        </div>

        <div>
            <label for="reference_seen"><?= e(__('jobs_reference_seen')) ?></label>
            <input type="text"
                   id="reference_seen"
                   name="reference_seen"
                   value="<?= e($job['reference_seen'] ?? '') ?>">
        </div>

        <div>
            <label for="portal_applied"><?= e(__('jobs_portal_applied')) ?></label>
            <input type="text"
                   id="portal_applied"
                   name="portal_applied"
                   value="<?= e($job['portal_applied'] ?? '') ?>">
        </div>

        <div>
            <label for="reference_applied"><?= e(__('jobs_reference_applied')) ?></label>
            <input type="text"
                   id="reference_applied"
                   name="reference_applied"
                   value="<?= e($job['reference_applied'] ?? '') ?>">
        </div>

        <div>
            <label for="location"><?= e(__('jobs_location')) ?></label>
            <input type="text"
                   id="location"
                   name="location"
                   value="<?= e($job['location'] ?? '') ?>">
        </div>

        <div>
            <label for="application_date"><?= e(__('jobs_date')) ?></label>
            <input type="date"
                   id="application_date"
                   name="application_date"
                   value="<?= e($job['application_date'] ?? '') ?>">
        </div>

        <div>
            <label for="status"><?= e(__('jobs_status')) ?></label>
            <select id="status" name="status">
                <?= select_options('job_status', $job['status'] ?? '') ?>
            </select>
        </div>
    </div>

    <div style="margin-top: 1rem;">
        <label for="notes"><?= e(__('jobs_notes')) ?></label>
        <textarea id="notes"
                  name="notes"
                  rows="5"><?= e($job['notes'] ?? '') ?></textarea>
    </div>

    <div style="margin-top: 1.25rem; display: flex; gap: .75rem;">
        <button type="submit" class="button primary"><?= e(__('jobs_save')) ?></button>
        <a href="<?= base_url('jobs') ?>" class="button"><?= e(__('jobs_back')) ?></a>
    </div>
</form>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>