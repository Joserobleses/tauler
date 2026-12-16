<?php
declare(strict_types=1);

use App\Auth;
use App\NotificationService;

$pageTitle = __('menu_notifications');
require dirname(__DIR__) . '/partials/header.php';

$user = Auth::user();
$notifications = NotificationService::getUserNotifications((int)$user['id'], false, 100);
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 style="margin-bottom: .25rem;"><?= e($pageTitle) ?></h1>
        <p style="color: var(--muted);">Avisos de orientación, novedades sobre tus candidaturas y mensajes importantes.</p>
    </div>
    <div class="toolbar" style="margin-bottom: 0;">
        <form action="<?= base_url('notifications/read-all') ?>" method="post" style="display:inline;">
            <?= csrf_field() ?>
            <button type="submit" class="button button-secondary">
                ✓ Marcar todas como leídas
            </button>
        </form>
    </div>
</div>

<section class="card">
    <?php if (empty($notifications)): ?>
        <p style="color: var(--muted); font-size: .9rem;">No tienes notificaciones en este momento.</p>
    <?php else: ?>
        <div style="display: flex; flex-direction: column; gap: .75rem;">
            <?php foreach ($notifications as $n): ?>
                <div style="padding: 1rem; border: 1px solid var(--border); border-radius: var(--radius); background: <?= $n['is_read'] ? '#ffffff' : '#f0fdf4' ?>; border-left: 4px solid <?= $n['is_read'] ? 'var(--border)' : 'var(--primary)' ?>; display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem;">
                    <div>
                        <div style="display: flex; align-items: center; gap: .5rem; margin-bottom: .25rem;">
                            <strong style="font-size: 1rem;"><?= e($n['title']) ?></strong>
                            <?php if (!$n['is_read']): ?>
                                <span class="badge badge-info" style="font-size: .7rem;">Nueva</span>
                            <?php endif; ?>
                        </div>
                        <p style="font-size: .9rem; color: #334155; margin-bottom: .4rem;"><?= e($n['message']) ?></p>
                        <span style="font-size: .75rem; color: var(--muted);"><?= e(format_datetime($n['created_at'])) ?> <?= !empty($n['sender_name']) ? '· Por: ' . e($n['sender_name']) : '' ?></span>
                    </div>

                    <?php if (!$n['is_read']): ?>
                        <form action="<?= base_url('notifications/read?id=' . $n['id']) ?>" method="post">
                            <?= csrf_field() ?>
                            <button type="submit" class="button button-sm button-secondary" style="font-size: .75rem; white-space: nowrap;">
                                Marcar leída
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
