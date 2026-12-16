<?php
declare(strict_types=1);

use App\Auth;
use App\SponsorService;

$pageTitle = __('menu_sponsors');
require dirname(__DIR__) . '/partials/header.php';

$sponsors = SponsorService::listAll();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 style="margin-bottom: .25rem;"><?= e($pageTitle) ?></h1>
        <p style="color: var(--muted);">Entidades, instituciones y empresas colaboradoras visibles en el pie del panel.</p>
    </div>
    <div class="toolbar" style="margin-bottom: 0;">
        <a href="<?= base_url('sponsors/create') ?>" class="button">
            ➕ <?= e(__('sponsors_new')) ?>
        </a>
    </div>
</div>

<section class="card">
    <?php if (empty($sponsors)): ?>
        <p style="color: var(--muted); font-size: .9rem;">No hay patrocinadores registrados todavía.</p>
    <?php else: ?>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Logo</th>
                        <th>Nombre</th>
                        <th>Web Oficial</th>
                        <th>Descripción</th>
                        <th>Orden</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sponsors as $s): ?>
                        <tr>
                            <td>
                                <?php if (!empty($s['logo_url'])): ?>
                                    <img src="<?= e($s['logo_url']) ?>" alt="<?= e($s['name']) ?>" style="max-height: 35px; max-width: 90px; object-fit: contain;">
                                <?php else: ?>
                                    <span style="font-size: 1.5rem;">🏢</span>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= e($s['name']) ?></strong></td>
                            <td>
                                <?php if (!empty($s['website_url'])): ?>
                                    <a href="<?= e($s['website_url']) ?>" target="_blank" rel="noopener">Visitar web ↗</a>
                                <?php else: ?>
                                    <span style="color: var(--muted);">-</span>
                                <?php endif; ?>
                            </td>
                            <td style="font-size: .85rem; color: var(--muted);"><?= e($s['description'] ?: '-') ?></td>
                            <td><?= (int)$s['sort_order'] ?></td>
                            <td>
                                <span class="badge <?= $s['is_active'] ? 'badge-success' : 'badge-danger' ?>">
                                    <?= $s['is_active'] ? 'Activo' : 'Inactivo' ?>
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; gap: .4rem;">
                                    <a href="<?= base_url('sponsors/edit?id=' . $s['id']) ?>" class="button button-sm button-secondary">✏️</a>
                                    <form action="<?= base_url('sponsors/delete?id=' . $s['id']) ?>" method="post" data-confirm="<?= e(__('confirm_delete_sponsor')) ?>" style="display:inline;">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="button button-sm button-danger">🗑️</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
