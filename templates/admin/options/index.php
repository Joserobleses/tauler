<?php
declare(strict_types=1);

$pageTitle = __('admin_options_title');

require dirname(__DIR__, 2) . '/partials/header.php';

$definitions = option_list_definitions();

$currentList = (string)($_GET['list'] ?? array_key_first($definitions));

if (!isset($definitions[$currentList])) {
    $currentList = array_key_first($definitions);
}

$options = option_rows($currentList, false);
?>

<h1><?= e($pageTitle) ?></h1>
<p><?= e(__('admin_options_help')) ?></p>

<form action="<?= base_url('admin/options') ?>" method="GET" class="toolbar">
    <label for="list" class="visually-hidden"><?= e(__('admin_options_list')) ?></label>

    <select id="list"
            name="list"
            data-autosubmit
            style="max-width: 420px;">
        <?php foreach ($definitions as $key => $labels): ?>
            <option value="<?= e($key) ?>" <?= $key === $currentList ? 'selected' : '' ?>>
                <?= e(option_list_name($key)) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <a href="<?= base_url('admin/options/create?list=' . urlencode($currentList)) ?>"
       class="button primary">
        <?= e(__('admin_options_add')) ?>
    </a>
</form>

<?php if (empty($options)): ?>
    <p><?= e(__('admin_options_help')) ?></p>
<?php else: ?>
    <table>
        <caption class="visually-hidden"><?= e($pageTitle) ?></caption>

        <thead>
            <tr>
                <th scope="col"><?= e(__('admin_options_sort')) ?></th>
                <th scope="col"><?= e(__('admin_options_code')) ?></th>
                <th scope="col"><?= e(__('admin_options_labels')) ?></th>
                <th scope="col"><?= e(__('admin_options_active')) ?></th>
                <th scope="col"><?= e(__('admin_options_actions')) ?></th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($options as $option): ?>
                <tr>
                    <td><?= e((string)$option['sort_order']) ?></td>
                    <td><?= e($option['code']) ?></td>
                    <td><?= e(option_label_from_row($option)) ?></td>
                    <td>
                        <?= $option['is_active']
                            ? e(__('admin_options_active_yes'))
                            : e(__('admin_options_active_no')) ?>
                    </td>
                    <td>
                        <a href="<?= base_url('admin/options/edit?id=' . (int)$option['id']) ?>">
                            <?= e(__('edit')) ?>
                        </a>

                        <form action="<?= base_url('admin/options/toggle?id=' . (int)$option['id']) ?>"
                              method="post"
                              style="display:inline;">
                            <?= csrf_field() ?>
                            <button type="submit" class="link-button">
                                <?= $option['is_active']
                                    ? e(__('admin_options_disable'))
                                    : e(__('admin_options_enable')) ?>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require dirname(__DIR__, 2) . '/partials/footer.php'; ?>