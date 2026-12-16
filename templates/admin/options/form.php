<?php
declare(strict_types=1);

$pageTitle = isset($option) && $option
    ? __('admin_options_edit')
    : __('admin_options_add');

require dirname(__DIR__, 2) . '/partials/header.php';

$isEdit = isset($option) && $option;

$listKey = $isEdit
    ? $option['list_key']
    : (string)($_GET['list'] ?? '');

$definitions = option_list_definitions();

if (!isset($definitions[$listKey])) {
    $listKey = array_key_first($definitions);
}

$action = $isEdit
    ? base_url('admin/options/update?id=' . (int)$option['id'])
    : base_url('admin/options/store');

$languages = [
    'es' => 'Castellano',
    'ca' => 'Català',
    'eu' => 'Euskera',
    'gl' => 'Galego',
    'en' => 'English',
];
?>

<h1><?= e($pageTitle) ?></h1>

<p>
    <?= e(__('admin_options_current_list')) ?>:
    <strong><?= e(option_list_name($listKey)) ?></strong>
</p>

<form action="<?= e($action) ?>" method="POST" style="max-width: 900px;">
    <?= csrf_field() ?>

    <input type="hidden" name="list_key" value="<?= e($listKey) ?>">

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1rem;">
        <div>
            <label for="code"><?= e(__('admin_options_code')) ?></label>

            <input type="text"
                   id="code"
                   name="code"
                   value="<?= e($option['code'] ?? '') ?>"
                   <?= ($isEdit && $option['is_system']) ? 'readonly' : '' ?>
                   style="<?= ($isEdit && $option['is_system']) ? 'background:#f1f5f9;' : '' ?>">

            <?php if ($isEdit && $option['is_system']): ?>
                <p style="font-size:.875rem; color:var(--muted); margin-top:.35rem;">
                    <?= e(__('admin_options_system_code')) ?>
                </p>
            <?php endif; ?>
        </div>

        <div>
            <label for="sort_order"><?= e(__('admin_options_sort')) ?></label>
            <input type="number"
                   id="sort_order"
                   name="sort_order"
                   value="<?= e((string)($option['sort_order'] ?? 0)) ?>">
        </div>

        <div>
            <label for="is_active"><?= e(__('admin_options_active')) ?></label>

            <select id="is_active" name="is_active">
                <option value="1" <?= (!isset($option['is_active']) || $option['is_active']) ? 'selected' : '' ?>>
                    <?= e(__('admin_options_active_yes')) ?>
                </option>
                <option value="0" <?= (isset($option['is_active']) && !$option['is_active']) ? 'selected' : '' ?>>
                    <?= e(__('admin_options_active_no')) ?>
                </option>
            </select>
        </div>
    </div>

    <h2 style="margin-top: 1.5rem;"><?= e(__('admin_options_labels')) ?></h2>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1rem;">
        <?php foreach ($languages as $langCode => $langName): ?>
            <div>
                <label for="label_<?= e($langCode) ?>"><?= e($langName) ?></label>

                <input type="text"
                       id="label_<?= e($langCode) ?>"
                       name="label_<?= e($langCode) ?>"
                       value="<?= e($option['label_' . $langCode] ?? '') ?>">
            </div>
        <?php endforeach; ?>
    </div>

    <div style="margin-top: 1.25rem; display: flex; gap: .75rem;">
        <button type="submit" class="button primary"><?= e(__('admin_options_save')) ?></button>
        <a href="<?= base_url('admin/options?list=' . urlencode($listKey)) ?>" class="button">
            <?= e(__('admin_options_back')) ?>
        </a>
    </div>
</form>

<?php require dirname(__DIR__, 2) . '/partials/footer.php'; ?>