<?php
declare(strict_types=1);

use App\Organization;

$pageTitle = __('admin_organization_title');

require dirname(__DIR__) . '/partials/header.php';

$settings = Organization::getAll();

$defaults = [
    'org_primary_color' => '#2563eb',
    'org_secondary_color' => '#1d4ed8',
    'org_accent_color' => '#f59e0b',
];

function valid_hex_color(?string $value, string $default): string {
    if ($value !== null && preg_match('/^#[0-9a-fA-F]{6}$/', $value)) {
        return $value;
    }

    return $default;
}
?>

<h1><?= e($pageTitle) ?></h1>
<p><?= e(__('admin_organization_help')) ?></p>

<form action="<?= base_url('admin/organization/save') ?>" method="POST" style="max-width: 700px;">
    <?= csrf_field() ?>

    <div style="display: flex; flex-direction: column; gap: 1.25rem;">
        <div>
            <label for="org_name"><?= e(__('org_name')) ?></label>
            <input type="text"
                   id="org_name"
                   name="org_name"
                   value="<?= e($settings['org_name'] ?? '') ?>">
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
            <?php foreach ($defaults as $field => $default): ?>
                <?php
                $labelKey = $field;
                $value = valid_hex_color($settings[$field] ?? $default, $default);
                ?>
                <div>
                    <label for="<?= e($field) ?>"><?= e(__($labelKey)) ?></label>

                    <div style="display: flex; gap: .5rem; align-items: center;">
                        <input type="color"
                               id="<?= e($field) ?>_picker"
                               value="<?= e($value) ?>"
                               data-color-target="<?= e($field) ?>"
                               aria-label="<?= e(__($labelKey)) ?>"
                               style="width: 64px; height: 48px; padding: 4px;">

                        <input type="text"
                               id="<?= e($field) ?>"
                               name="<?= e($field) ?>"
                               value="<?= e($value) ?>"
                               placeholder="#000000"
                               pattern="^#[0-9a-fA-F]{6}$"
                               maxlength="7"
                               style="max-width: 130px;">
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div>
            <label for="org_logo_url"><?= e(__('org_logo_url')) ?></label>
            <input type="url"
                   id="org_logo_url"
                   name="org_logo_url"
                   value="<?= e($settings['org_logo_url'] ?? '') ?>"
                   placeholder="https://...">
        </div>

        <div>
            <label for="org_favicon_url"><?= e(__('org_favicon_url')) ?></label>
            <input type="url"
                   id="org_favicon_url"
                   name="org_favicon_url"
                   value="<?= e($settings['org_favicon_url'] ?? '') ?>"
                   placeholder="https://...">
        </div>

        <fieldset style="border: 1px solid var(--border); border-radius: var(--radius); padding: 1rem 1.15rem; margin: 0;">
            <legend style="padding: 0 .4rem; font-weight: 600; font-size: .9rem;"><?= e(__('admin_legal_section')) ?></legend>
            <p style="font-size: .8rem; color: var(--muted); margin: 0 0 1rem;"><?= e(__('admin_legal_help')) ?></p>
            <div style="display: grid; gap: 1rem;">
                <div>
                    <label for="legal_holder_name"><?= e(__('admin_legal_holder_name')) ?></label>
                    <input type="text"
                           id="legal_holder_name"
                           name="legal_holder_name"
                           value="<?= e($settings['legal_holder_name'] ?? '') ?>"
                           autocomplete="organization">
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
                    <div>
                        <label for="legal_holder_nif"><?= e(__('admin_legal_holder_nif')) ?></label>
                        <input type="text"
                               id="legal_holder_nif"
                               name="legal_holder_nif"
                               value="<?= e($settings['legal_holder_nif'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="legal_holder_email"><?= e(__('admin_legal_holder_email')) ?></label>
                        <input type="email"
                               id="legal_holder_email"
                               name="legal_holder_email"
                               value="<?= e($settings['legal_holder_email'] ?? '') ?>">
                    </div>
                </div>
                <div>
                    <label for="legal_holder_address"><?= e(__('admin_legal_holder_address')) ?></label>
                    <textarea id="legal_holder_address" name="legal_holder_address" rows="2"><?= e($settings['legal_holder_address'] ?? '') ?></textarea>
                </div>
                <div>
                    <label for="legal_dpo_email"><?= e(__('admin_legal_dpo_email')) ?></label>
                    <input type="email"
                           id="legal_dpo_email"
                           name="legal_dpo_email"
                           value="<?= e($settings['legal_dpo_email'] ?? '') ?>">
                </div>
            </div>
        </fieldset>
    </div>

    <div style="margin-top: 1.5rem;">
        <button type="submit" class="button primary">
            <?= e(__('admin_organization_save')) ?>
        </button>
    </div>
</form>

<script nonce="<?= csp_nonce() ?>">
    document.querySelectorAll('input[type="color"][data-color-target]').forEach(function (picker) {
        const targetId = picker.getAttribute('data-color-target');
        const textInput = document.getElementById(targetId);

        if (!textInput) {
            return;
        }

        picker.addEventListener('input', function () {
            textInput.value = picker.value;
        });

        textInput.addEventListener('input', function () {
            const value = textInput.value.trim();

            if (/^#[0-9a-fA-F]{6}$/.test(value)) {
                picker.value = value;
            }
        });
    });
</script>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>