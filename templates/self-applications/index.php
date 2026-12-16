<?php
declare(strict_types=1);
use App\Auth;
$pageTitle = __('self_app_title');
require dirname(__DIR__) . '/partials/header.php';

$db = getDB();
$user = Auth::user();
$q = trim((string)($_GET['q'] ?? ''));

$where = ['is_archived = 0'];
$params = [];
if (!Auth::isAdmin()) {
    $where[] = 'user_id = :user_id';
    $params['user_id'] = $user['id'];
}
if ($q !== '') {
    $where[] = '(company LIKE :q1 OR position_area LIKE :q2)';
    $params['q1'] = '%' . $q . '%';
    $params['q2'] = '%' . $q . '%';
}

$sql = "SELECT s.*, u.name AS user_name FROM self_applications s LEFT JOIN users u ON u.id = s.user_id WHERE " . implode(' AND ', $where) . " ORDER BY s.submission_date DESC, s.id DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();
?>

<h1><?= e($pageTitle) ?></h1>

<form action="<?= base_url('self-applications') ?>" method="GET" class="toolbar">
    <label for="q" class="visually-hidden"><?= e(__('search')) ?></label>
    <input type="text" id="q" name="q" value="<?= e($q) ?>" placeholder="<?= e(__('search')) ?>..." style="max-width: 420px;">
    <button type="submit" class="button"><?= e(__('search')) ?></button>
    <a href="<?= base_url('self-applications/create') ?>" class="button primary"><?= e(__('self_app_new')) ?></a>
</form>

<?php if (empty($items)): ?>
    <p><?= e(__('self_app_empty')) ?></p>
<?php else: ?>
        <table>
        <caption class="visually-hidden"><?= e($pageTitle) ?></caption>
        <thead>
            <tr>
                <?php if (Auth::isAdmin()): ?><th><?= e(__('user')) ?></th><?php endif; ?>
                <th><?= e(__('self_app_company')) ?></th>
                <th><?= e(__('self_app_position_area')) ?></th>
                <th><?= e(__('self_app_submission_method')) ?></th>
                <th><?= e(__('self_app_submission_date')) ?></th>
                <th><?= e(__('self_app_status')) ?></th>
                <th><?= e(__('self_app_actions')) ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $i): ?>
                <tr>
                    <?php if (Auth::isAdmin()): ?><td><?= e($i['user_name']) ?></td><?php endif; ?>
                    <td><?= e($i['company']) ?></td>
                    <td><?= e($i['position_area']) ?></td>
                    <td><?= e(option_label('self_app_method', $i['submission_method'])) ?></td>
                    <td><?= e(format_date($i['submission_date'])) ?></td>
                    <td><strong><?= e(option_label('self_app_status', $i['status'])) ?></strong></td>
                    <td style="white-space: nowrap;">
                        <a href="<?= base_url('self-applications/detail?id=' . (int)$i['id']) ?>"
                           class="button" style="padding: .35rem .65rem; font-size: .875rem; margin-right: .35rem;">
                            📇 <?= e(__('detail_title')) ?>
                        </a>
                        <a href="<?= base_url('self-applications/edit?id=' . (int)$i['id']) ?>"
                           class="button" style="padding: .35rem .65rem; font-size: .875rem; margin-right: .35rem;">
                            ✏️
                        </a>
                        <form action="<?= base_url('self-applications/archive?id=' . (int)$i['id']) ?>" method="post" style="display:inline;"
                              data-confirm="<?= e(__('confirm_archive')) ?>">
                            <?= csrf_field() ?>
                            <button type="submit" class="button" style="padding: .35rem .65rem; font-size: .875rem; color: var(--error);">
                                🗑
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>