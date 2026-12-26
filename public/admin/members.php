<?php
require dirname(__DIR__, 2) . '/src/bootstrap.php';

require_role('staff');

$term = mb_substr(input($_GET, 'q'), 0, 100);
$status = input($_GET, 'status');
$result = $members->search($term, $status, (int) input($_GET, 'page'));
$counts = $members->statusCounts();
$link = fn (int $page): string => '?' . http_build_query(['q' => $term, 'status' => $status, 'page' => $page]);

$title = 'Members';
$styles = ['admin'];
require dirname(__DIR__, 2) . '/views/header.php';
?>
<section class="wrap section">
    <h1>Members</h1>
    <div class="grid four stats">
        <?php foreach ($counts as $name => $count): ?>
            <a class="card stat" href="?status=<?= e($name) ?>"><strong><?= $count ?></strong><span><?= e(ucfirst($name)) ?></span></a>
        <?php endforeach; ?>
    </div>

    <form class="toolbar" method="get">
        <input type="search" name="q" value="<?= e($term) ?>" placeholder="Search name, email or mobile" aria-label="Search members" maxlength="100">
        <select name="status" aria-label="Filter by status">
            <option value="">All statuses</option>
            <?php foreach (array_keys($counts) as $name): ?>
                <option value="<?= e($name) ?>" <?= $status === $name ? 'selected' : '' ?>><?= e(ucfirst($name)) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="button small" type="submit">Search</button>
        <a href="/admin/members.php">Clear</a>
    </form>

    <div class="table-box">
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Plan</th><th>Status</th><th>End date</th><th><span class="sr-only">Actions</span></th></tr></thead>
            <tbody>
            <?php foreach ($result['rows'] as $row): $state = effective_status($row); ?>
                <tr>
                    <td data-label="Name"><?= e($row['first_name'] . ' ' . $row['last_name']) ?></td>
                    <td data-label="Email"><?= e($row['email']) ?></td>
                    <td data-label="Plan"><?= e($row['plan_name']) ?></td>
                    <td data-label="Status"><span class="badge <?= e($state) ?>"><?= e(ucfirst($state)) ?></span></td>
                    <td data-label="End date"><?= e(pretty_date($row['end_date'])) ?></td>
                    <td><a href="/admin/member.php?id=<?= (int) $row['id'] ?>">View</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$result['rows']): ?>
                <tr><td colspan="6" class="empty">No members match your search.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <p class="pager">
        <?php if ($result['page'] > 1): ?><a href="<?= e($link($result['page'] - 1)) ?>">Previous</a><?php endif; ?>
        <span>Page <?= $result['page'] ?> of <?= $result['pages'] ?> · <?= $result['total'] ?> member<?= $result['total'] === 1 ? '' : 's' ?></span>
        <?php if ($result['page'] < $result['pages']): ?><a href="<?= e($link($result['page'] + 1)) ?>">Next</a><?php endif; ?>
    </p>
</section>
<?php require dirname(__DIR__, 2) . '/views/footer.php'; ?>
