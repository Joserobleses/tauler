<?php
declare(strict_types=1);

use App\Auth;
use App\PlatformService;

$pageTitle = __('platforms_title');
require dirname(__DIR__) . '/partials/header.php';

$user = Auth::user();
$platforms = PlatformService::listForUser((int)$user['id']);
$predefined = PlatformService::getPredefinedPlatforms();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 style="margin-bottom: .25rem;"><?= e($pageTitle) ?></h1>
        <p style="color: var(--muted);"><?= e(__('platforms_subtitle')) ?></p>
    </div>
    <div class="toolbar" style="margin-bottom: 0;">
        <a href="<?= base_url('platforms/create') ?>" class="button">
            ➕ <?= e(__('platforms_new')) ?>
        </a>
    </div>
</div>

<!-- MIS PLATAFORMAS GUARDADAS -->
<section class="card" style="margin-bottom: 2rem;">
    <h2 style="font-size: 1.15rem; margin-top: 0; margin-bottom: 1rem;">🔑 Mis Portales y Accesos Guardados</h2>

    <?php if (empty($platforms)): ?>
        <p style="color: var(--muted); font-size: .9rem;">No tienes plataformas personalizadas registradas todavía. Añade tus cuentas abajo para tenerlas a mano con un solo clic.</p>
    <?php else: ?>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Plataforma</th>
                        <th>Usuario / Email</th>
                        <th>Contraseña Cifrada</th>
                        <th>Categoría</th>
                        <th>Acceso Directo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($platforms as $p): ?>
                        <tr>
                            <td>
                                <strong><?= e($p['platform_name']) ?></strong>
                                <?php if (!empty($p['notes'])): ?>
                                    <div style="font-size: .8rem; color: var(--muted);"><?= e($p['notes']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?= e($p['username'] ?: '-') ?></td>
                            <td>
                                <?php if (!empty($p['decrypted_password'])): ?>
                                    <span class="pwd-field" id="pwd-<?= $p['id'] ?>" style="font-family: monospace; letter-spacing: 2px;">••••••••</span>
                                    <button type="button" class="button button-sm button-secondary" style="padding: 2px 6px; font-size: .75rem; margin-left: .5rem;" data-toggle-pwd="pwd-<?= (int)$p['id'] ?>" data-password="<?= e($p['decrypted_password']) ?>" aria-label="<?= e(__('platforms_reveal_pass')) ?>" aria-pressed="false"><?= app_icon('eye') ?></button>
                                <?php else: ?>
                                    <span style="color: var(--muted);">-</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge badge-info"><?= e($p['category']) ?></span></td>
                            <td>
                                <a href="<?= e($p['website_url']) ?>" target="_blank" rel="noopener noreferrer" class="button button-sm" style="background:#2563eb; color:white; text-decoration:none;">
                                    🚀 <?= e(__('platforms_open')) ?>
                                </a>
                            </td>
                            <td>
                                <div style="display: flex; gap: .4rem;">
                                    <a href="<?= base_url('platforms/edit?id=' . $p['id']) ?>" class="button button-sm button-secondary">✏️</a>
                                    <form action="<?= base_url('platforms/delete?id=' . $p['id']) ?>" method="post" data-confirm="<?= e(__('confirm_delete_platform')) ?>" style="display:inline;">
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

<!-- PORTALES DE EMPLEO POPULARES Y APIS -->
<section class="card">
    <h2 style="font-size: 1.15rem; margin-top: 0; margin-bottom: 1rem;">🌐 Principales Portales y APIs de Empleo</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1rem;">
        <?php foreach ($predefined as $portal): ?>
            <div style="border: 1px solid var(--border); border-radius: var(--radius); padding: 1rem; background: #fafbfc;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: .5rem;">
                    <strong><?= e($portal['name']) ?></strong>
                    <span class="badge badge-info" style="font-size:.7rem;"><?= e($portal['cat']) ?></span>
                </div>
                <div style="display: flex; gap: .5rem; margin-top: .75rem; flex-wrap: wrap;">
                    <a href="<?= e($portal['url']) ?>" target="_blank" rel="noopener" class="button button-sm button-secondary">
                        🔗 Visitar Web
                    </a>
                    <a href="<?= base_url('platforms/create?name=' . urlencode($portal['name']) . '&url=' . urlencode($portal['url']) . '&cat=' . urlencode($portal['cat']) . '&api=' . urlencode($portal['api'])) ?>" class="button button-sm">
                        + Guardar Cuenta
                    </a>
                </div>
                <?php if (!empty($portal['api'])): ?>
                    <div style="margin-top: .5rem; font-size: .75rem;">
                        <a href="<?= e($portal['api']) ?>" target="_blank" rel="noopener" style="color: var(--muted);">📡 Ver API Pública</a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<script nonce="<?= csp_nonce() ?>">
function togglePwd(id, val) {
    const el = document.getElementById('pwd-' + id);
    if (el.textContent === '••••••••') {
        el.textContent = val;
    } else {
        el.textContent = '••••••••';
    }
}
</script>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
