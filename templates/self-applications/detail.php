<?php
declare(strict_types=1);

use App\AttachmentService;

// Determinar el slug de la URL según el tipo
$moduleSlug = match ($type ?? '') {
    'job' => 'jobs',
    'training' => 'trainings',
    'self_app' => 'self-applications',
    default => 'jobs',
};

$pageTitle = __('detail_title') . ' - ' . e(($record['position'] ?? $record['course_name'] ?? $record['company'] ?? '') . ' @ ' . ($record['company'] ?? $record['organism'] ?? $record['position_area'] ?? ''));

require dirname(__DIR__) . '/partials/header.php';

$attachmentCategories = [
    'cv' => __('cat_cv'),
    'cover_letter' => __('cat_cover_letter'),
    'receipt' => __('cat_receipt'),
    'contract' => __('cat_contract'),
    'diploma' => __('cat_diploma'),
    'offer_screenshot' => __('cat_offer_screenshot'),
    'other' => __('cat_other'),
];

// Campos que no queremos mostrar en el bloque "Datos principales"
$hiddenFields = ['id', 'user_id', 'is_archived', 'created_at', 'updated_at'];
?>

<div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.5rem;">
    <h1 style="margin: 0;"><?= e($pageTitle) ?></h1>
    <a href="<?= base_url($backUrl) ?>" class="button"><?= e(__('detail_back')) ?></a>
</div>

<!-- Datos principales del registro -->
<section class="card" style="margin-bottom: 1.5rem;">
    <h2><?= e($moduleTitle) ?></h2>
    <dl style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; margin: 0;">
        <?php foreach ($record as $key => $value): ?>
            <?php if (in_array($key, $hiddenFields, true)) continue; ?>
            <div>
                <dt style="font-weight: 600; color: var(--muted); font-size: .875rem;"><?= e(ucfirst(str_replace('_', ' ', $key))) ?></dt>
                <dd style="margin: .25rem 0 0 0;">
                    <?php
                    // Formatear fechas automáticamente
                    if (preg_match('/_date$/', $key) && $value) {
                        echo e(format_date((string)$value));
                    } elseif (preg_match('/_at$/', $key) && $value) {
                        echo e(format_datetime((string)$value));
                    } else {
                        echo e((string)($value ?? '-'));
                    }
                    ?>
                </dd>
            </div>
        <?php endforeach; ?>
    </dl>
</section>

<!-- Datos de contacto -->
<section class="card" style="margin-bottom: 1.5rem;">
    <h2><?= e(__('detail_contact')) ?></h2>
    <form action="<?= base_url($moduleSlug . '/detail/contact?id=' . (int)$record['id']) ?>" method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
        <?= csrf_field() ?>
        <div>
            <label for="contact_name"><?= e(__('detail_contact_name')) ?></label>
            <input type="text" id="contact_name" name="contact_name" value="<?= e($contact['contact_name'] ?? '') ?>">
        </div>
        <div>
            <label for="contact_phone"><?= e(__('detail_contact_phone')) ?></label>
            <div class="input-tel-wrap">
                <input type="tel" id="contact_phone" name="contact_phone" value="<?= e($contact['contact_phone'] ?? '') ?>" placeholder="+34 600 000 000">
            </div>
        </div>
        <div>
            <label for="contact_email"><?= e(__('detail_contact_email')) ?></label>
            <input type="email" id="contact_email" name="contact_email" value="<?= e($contact['contact_email'] ?? '') ?>">
        </div>
        <div>
            <label for="contact_role"><?= e(__('detail_contact_role')) ?></label>
            <input type="text" id="contact_role" name="contact_role" value="<?= e($contact['contact_role'] ?? '') ?>">
        </div>
        <div style="display: flex; align-items: end;">
            <button type="submit" class="button primary"><?= e(__('detail_save_contact')) ?></button>
        </div>
    </form>
</section>

<!-- Pasos del proceso (Timeline) -->
<section class="card" style="margin-bottom: 1.5rem;">
    <h2><?= e(__('detail_steps')) ?></h2>

    <form action="<?= base_url($moduleSlug . '/detail/step?id=' . (int)$record['id']) ?>" method="POST" style="display: grid; grid-template-columns: auto 1fr auto; gap: 1rem; align-items: end; margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--border);">
        <?= csrf_field() ?>
        <div>
            <label for="step_date"><?= e(__('detail_step_date')) ?></label>
            <input type="date" id="step_date" name="step_date" value="<?= e(date('Y-m-d')) ?>" required>
        </div>
        <div>
            <label for="description"><?= e(__('detail_step_desc')) ?></label>
            <input type="text" id="description" name="description" required>
        </div>
        <button type="submit" class="button primary"><?= e(__('detail_step_add')) ?></button>
    </form>

    <?php if (empty($steps)): ?>
        <p style="color: var(--muted);"><?= e(__('detail_steps_empty')) ?></p>
    <?php else: ?>
        <ol style="list-style: none; padding: 0; margin: 0; position: relative;">
            <?php foreach ($steps as $step): ?>
                <li style="display: grid; grid-template-columns: auto 1fr auto; gap: 1rem; padding: 1rem 0; border-bottom: 1px solid var(--border);">
                    <div style="background: var(--primary); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0;">
                        <?= e(substr($step['step_date'], 8, 2)) ?>
                    </div>
                    <div>
                        <strong><?= e(format_date($step['step_date'])) ?></strong>
                        <p style="margin: .25rem 0 0 0;"><?= e($step['description']) ?></p>
                        <small style="color: var(--muted);"><?= e($step['author_name'] ?? '') ?> · <?= e(format_datetime($step['created_at'] ?? null)) ?></small>
                    </div>
                    <form action="<?= base_url($moduleSlug . '/detail/step/delete?parent_id=' . (int)$record['id'] . '&step_id=' . (int)$step['id']) ?>" method="post" data-confirm="<?= e(__('confirm_delete_step')) ?>">
                        <?= csrf_field() ?>
                        <button type="submit" class="link-button" style="color: var(--error);">×</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ol>
    <?php endif; ?>
</section>

<!-- Adjuntos con drag & drop -->
<section class="card">
    <h2><?= e(__('detail_attachments')) ?></h2>

    <form action="<?= base_url($moduleSlug . '/detail/upload?id=' . (int)$record['id']) ?>" method="POST" enctype="multipart/form-data" style="display: grid; grid-template-columns: 2fr 1fr auto; gap: 1rem; align-items: end; margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--border);">
        <?= csrf_field() ?>
        <div>
            <label><?= e(__('detail_attachment_file')) ?> (máx. 40 MB)</label>
            <label class="dropzone" tabindex="0" role="button" aria-label="Arrastra un archivo aquí o haz clic para seleccionar">
                <div class="dropzone-icon">📤</div>
                <div class="dropzone-text">
                    <strong>Arrastra aquí</strong> tu archivo o <strong>haz clic para elegir</strong>
                    <br><small>docx, odt, pdf, jpg, bmp</small>
                </div>
                <input type="file" name="attachment" accept=".docx,.odt,.pdf,.jpg,.jpeg,.bmp" required>
                <div class="dropzone-filename" aria-live="polite"></div>
            </label>
        </div>
        <div style="display: flex; flex-direction: column; gap: .75rem;">
            <div>
                <label for="att_description"><?= e(__('detail_attachment_desc')) ?></label>
                <input type="text" id="att_description" name="description">
            </div>
            <div>
				<label for="att_category"><?= e(__('detail_attachment_category')) ?></label>
				<select id="att_category" name="category" required>
					<?php foreach ($attachmentCategories as $code => $label): ?>
						<option value="<?= e($code) ?>" <?= $code === 'other' ? 'selected' : '' ?>>
							<?= e($label) ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
        </div>
        <button type="submit" class="button primary"><?= e(__('detail_attachment_submit')) ?></button>
    </form>

    <?php if (empty($attachments)): ?>
        <p style="color: var(--muted);"><?= e(__('detail_attachments_empty')) ?></p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th><?= e(__('detail_attachment_file')) ?></th>
                    <th><?= e(__('detail_attachment_category')) ?></th>
                    <th>Tamaño</th>
                    <th>Subido por</th>
                    <th>Fecha</th>
                    <th><?= e(__('actions')) ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($attachments as $att): ?>
                    <?php
                    $previewUrl = base_url('preview-attachment?att_id=' . (int)$att['id']);
                    $downloadUrl = base_url($moduleSlug . '/detail/download?att_id=' . (int)$att['id']);
                    $ext = strtolower(pathinfo($att['original_name'], PATHINFO_EXTENSION));
                    $canPreview = in_array($ext, ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'], true);
                    ?>
                    <tr>
                        <td>
                            <strong><?= e($att['original_name']) ?></strong>
                            <?php if ($att['description']): ?>
                                <br><small style="color: var(--muted);"><?= e($att['description']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
							<?php
							$cat = $att['category'] ?? '';
							$catLabel = $cat !== '' ? ($attachmentCategories[$cat] ?? $cat) : '-';
							?>
							<strong><?= e($catLabel) ?></strong>
						</td>
                        <td><?= e(AttachmentService::humanSize((int)$att['size_bytes'])) ?></td>
                        <td><?= e($att['uploader_name'] ?? '-') ?></td>
                        <td><?= e(format_datetime($att['created_at'])) ?></td>
                        <td>
                            <div style="display: flex; gap: .35rem; align-items: center;">
                                <?php if ($canPreview): ?>
                                    <button type="button"
                                            class="icon-btn primary"
                                            title="<?= e(__('detail_attachment_preview') ?? 'Ver') ?>"
                                            aria-label="<?= e(__('detail_attachment_preview') ?? 'Ver') ?>"
                                            data-preview="<?= e($previewUrl) ?>" data-name="<?= e($att['original_name']) ?>" data-download="<?= e($downloadUrl) ?>" data-ext="<?= e($ext) ?>">
                                        <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    </button>
                                <?php else: ?>
                                    <span class="file-badge <?= e($ext) ?>"
                                          title="Este formato no se puede previsualizar. Descárgalo para verlo.">
                                        <?= e(strtoupper($ext)) ?>
                                    </span>
                                <?php endif; ?>

                                <a href="<?= e($downloadUrl) ?>"
                                   class="icon-btn"
                                   title="<?= e(__('detail_attachment_download') ?? 'Descargar') ?>"
                                   aria-label="<?= e(__('detail_attachment_download') ?? 'Descargar') ?>">
                                    <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                </a>

                                <form action="<?= base_url($moduleSlug . '/detail/attachment/delete?parent_id=' . (int)$record['id'] . '&att_id=' . (int)$att['id']) ?>"
                                      method="post" style="display:inline;"
                                      data-confirm="<?= e(__('detail_attachment_confirm_delete') ?? '¿Eliminar?') ?>">
                                    <?= csrf_field() ?>
                                    <button type="submit"
                                            class="icon-btn danger"
                                            title="<?= e(__('detail_attachment_delete') ?? 'Eliminar') ?>"
                                            aria-label="<?= e(__('detail_attachment_delete') ?? 'Eliminar') ?>">
                                        <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-2 14a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>