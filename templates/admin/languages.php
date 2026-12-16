<?php
declare(strict_types=1);

use App\I18n;

$pageTitle = __('admin_languages_title');

require dirname(__DIR__) . '/partials/header.php';

$languages = I18n::getAllLanguages();
$defaultLanguage = setting('default_language', 'es');
?>

<h1><?= e($pageTitle) ?></h1>

<p><?= e(__('admin_languages_help')) ?></p>

<form action="<?= base_url('admin/settings/languages/save') ?>" method="POST">
    <?= csrf_field() ?>

    <table style="max-width: 800px;">
        <caption class="visually-hidden"><?= e(__('admin_languages_title')) ?></caption>

        <thead>
            <tr>
                <th scope="col"><?= e(__('admin_languages_visible')) ?></th>
                <th scope="col">Idioma</th>
                <th scope="col">Nom natiu</th>
                <th scope="col"><?= e(__('admin_languages_default')) ?></th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($languages as $lang): ?>
                <tr>
                    <td>
                        <input type="checkbox"
                               name="visible[]"
                               value="<?= e($lang['code']) ?>"
                               id="visible_<?= e($lang['code']) ?>"
                               <?= $lang['is_active'] ? 'checked' : '' ?>>
                    </td>

                    <td>
                        <label for="visible_<?= e($lang['code']) ?>">
                            <?= e($lang['name_es']) ?>
                        </label>
                    </td>

                    <td><?= e($lang['name_native']) ?></td>

                    <td>
                        <input type="radio"
                               name="default_language"
                               value="<?= e($lang['code']) ?>"
                               <?= $defaultLanguage === $lang['code'] ? 'checked' : '' ?>
                               aria-label="<?= e(__('admin_languages_default')) ?>: <?= e($lang['name_es']) ?>">
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="margin-top: 1rem;">
        <button type="submit" class="button primary">
            <?= e(__('admin_languages_save')) ?>
        </button>
    </div>
</form>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>