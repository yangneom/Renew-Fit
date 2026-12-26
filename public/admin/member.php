<?php
require dirname(__DIR__, 2) . '/src/bootstrap.php';

require_role('staff');

$id = (int) input($_GET, 'id');
$member = $members->find($id);
if ($member === null) {
    http_response_code(404);
    exit('Member not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $actions = ['activate' => 'Membership activated.', 'suspend' => 'Membership suspended.', 'reactivate' => 'Suspension lifted.'];
    $action = input($_POST, 'action');
    $allowed = match (effective_status($member)) {
        'pending', 'expired' => ['activate'],
        'active' => ['activate', 'suspend'],
        'suspended' => ['reactivate'],
    };
    if (in_array($action, $allowed, true)) {
        $members->$action($id);
        flash($actions[$action]);
    } else {
        flash('That action is not available for this membership.');
    }
    redirect('/admin/member.php?id=' . $id);
}

$status = effective_status($member);
$title = $member['first_name'] . ' ' . $member['last_name'];
$styles = ['admin'];
$scripts = ['members'];
require dirname(__DIR__, 2) . '/views/header.php';
?>
<section class="wrap narrow section">
    <p><a href="/admin/members.php">← All members</a></p>
    <article class="card">
        <div class="row">
            <h1><?= e($title) ?></h1>
            <span class="badge <?= e($status) ?>"><?= e(ucfirst($status)) ?></span>
        </div>
        <dl class="details">
            <div><dt>Email</dt><dd><?= e($member['email']) ?></dd></div>
            <div><dt>Mobile</dt><dd><?= e($member['phone']) ?></dd></div>
            <div><dt>Date of birth</dt><dd><?= e(pretty_date($member['birthdate'])) ?></dd></div>
            <div><dt>Plan</dt><dd><?= e($member['plan_name']) ?> (<?= e(peso($member['price'])) ?>)</dd></div>
            <div><dt>Start date</dt><dd><?= e(pretty_date($member['start_date'])) ?></dd></div>
            <div><dt>End date</dt><dd><?= e(pretty_date($member['end_date'])) ?></dd></div>
        </dl>
        <div class="actions">
            <a class="button ghost" href="/admin/edit.php?id=<?= $id ?>">Edit information</a>
            <form method="post">
                <?= csrf_field() ?>
                <?php if ($status === 'suspended'): ?>
                    <button class="button" name="action" value="reactivate">Lift suspension</button>
                <?php else: ?>
                    <button class="button" name="action" value="activate" data-confirm="Record a <?= (int) $member['duration_months'] ?>-month period for this member?">
                        <?= ['pending' => 'Activate', 'active' => 'Renew', 'expired' => 'Renew'][$status] ?>
                    </button>
                <?php endif; ?>
                <?php if ($status === 'active'): ?>
                    <button class="button danger" name="action" value="suspend" data-confirm="Suspend this membership?">Suspend</button>
                <?php endif; ?>
            </form>
        </div>
    </article>
</section>
<?php require dirname(__DIR__, 2) . '/views/footer.php'; ?>
