<?php
declare(strict_types=1);

use App\Auth;
use App\ExportService;

$pageTitle = __('backups_title');
require dirname(__DIR__) . '/partials/header.php';

$backups = ExportService::listBackups();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 style="margin-bottom: .25rem;"><?= e($pageTitle) ?></h1>
        <p style="color: var(--muted);">Copias de seguridad completas de la base de datos y registros en formato JSON estándar.</p>
    </div>
    <div class="toolbar" style="margin-bottom: 0;">
        <form action="<?= base_url('backups/create') ?>" method="post" style="display:inline;">
            <?= csrf_field() ?>
            <button type="submit" class="button">
                💾 <?= e(__('backups_create')) ?>
            </button>
        </form>
    </div>
</div>

<section class="card">
    <h2 style="font-size: 1.15rem; margin-top: 0; margin-bottom: 1rem;">🗄️ <?= e(__('backups_list')) ?></h2>

    <?php if (empty($backups)): ?>
        <p style="color: var(--muted); font-size: .9rem;">No se han generado copias de seguridad todavía. Pulsa el botón superior para crear una ahora.</p>
    <?php else: ?>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Nombre del Archivo</th>
                        <th>Fecha de Creación</th>
                        <th>Tamaño</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($backups as $b): ?>
                        <tr>
                            <td><strong><?= e($b['filename']) ?></strong></td>
                            <td><?= e(format_datetime($b['date'])) ?></td>
                            <td style="font-size: .85rem; color: var(--muted);"><?= round($b['size'] / 1024, 1) ?> KB</td>
                            <td>
                                <a href="<?= base_url('export/json') ?>" class="button button-sm button-secondary">
                                    ⬇️ Descargar Copia
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
