<?php
declare(strict_types=1);

use App\Auth;

$pageTitle = __('jobs_title');

require dirname(__DIR__) . '/partials/header.php';

$db = getDB();
$user = Auth::user();

$q = trim((string)($_GET['q'] ?? ''));

$where = ['ja.is_archived = 0'];
$params = [];

if (!Auth::isAdmin()) {
    $where[] = 'ja.user_id = :user_id';
    $params['user_id'] = $user['id'];
}

if ($q !== '') {
    $where[] = '(
        ja.position LIKE :q1
        OR ja.company LIKE :q2
        OR ja.portal_seen LIKE :q3
        OR ja.portal_applied LIKE :q4
    )';

    $params['q1'] = '%' . $q . '%';
    $params['q2'] = '%' . $q . '%';
    $params['q3'] = '%' . $q . '%';
    $params['q4'] = '%' . $q . '%';
}

$sql = "
    SELECT ja.*, u.name AS user_name
    FROM job_applications ja
    LEFT JOIN users u ON u.id = ja.user_id
    WHERE " . implode(' AND ', $where) . "
    ORDER BY ja.application_date DESC, ja.id DESC
";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$jobs = $stmt->fetchAll();
?>

<h1><?= e($pageTitle) ?></h1>

<form action="<?= base_url('jobs') ?>" method="GET" class="toolbar">
    <label for="q" class="visually-hidden"><?= e(__('search')) ?></label>

    <input type="text"
           id="q"
           name="q"
           value="<?= e($q) ?>"
           placeholder="<?= e(__('jobs_search_placeholder')) ?>"
           style="max-width: 420px;">

    <button type="submit" class="button"><?= e(__('search')) ?></button>

    <a href="<?= base_url('jobs/create') ?>" class="button primary">
        <?= e(__('jobs_new')) ?>
    </a>
</form>

<?php if (empty($jobs)): ?>
    <p><?= e(__('jobs_empty')) ?></p>
<?php else: ?>
    <table>
        <caption class="visually-hidden"><?= e(__('jobs_title')) ?></caption>

        <thead>
            <tr>
                <?php if (Auth::isAdmin()): ?>
                    <th scope="col"><?= e(__('user')) ?></th>
                <?php endif; ?>

                <th scope="col"><?= e(__('jobs_position')) ?></th>
                <th scope="col"><?= e(__('jobs_company')) ?></th>
                <th scope="col"><?= e(__('jobs_location')) ?></th>
                <th scope="col"><?= e(__('jobs_date')) ?></th>
                <th scope="col"><?= e(__('jobs_status')) ?></th>
                <th scope="col"><?= e(__('jobs_actions')) ?></th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($jobs as $job): ?>
                <tr>
                    <?php if (Auth::isAdmin()): ?>
                        <td><?= e($job['user_name']) ?></td>
                    <?php endif; ?>

                    <td><?= e($job['position']) ?></td>
                    <td><?= e($job['company']) ?></td>
                    <td><?= e($job['location']) ?></td>
                    <td><?= e(format_date($job['application_date'])) ?></td>
                    <td><?= e(option_label('job_status', $job['status'])) ?></td>
                                        <td style="white-space: nowrap;">
                        <a href="<?= base_url('jobs/detail?id=' . (int)$job['id']) ?>"
                           class="button" style="padding: .35rem .65rem; font-size: .875rem; margin-right: .35rem;">
                            📇 <?= e(__('detail_title')) ?>
                        </a>
                        <a href="<?= base_url('jobs/edit?id=' . (int)$job['id']) ?>"
                           class="button" style="padding: .35rem .65rem; font-size: .875rem; margin-right: .35rem;">
                            ✏️
                        </a>
                        <form action="<?= base_url('jobs/archive?id=' . (int)$job['id']) ?>" method="post" style="display:inline;"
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