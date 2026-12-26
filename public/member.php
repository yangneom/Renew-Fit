<?php
require dirname(__DIR__) . '/src/bootstrap.php';

$user = require_role('member');
$member = $members->find($user['id']);
if ($member === null) {
    sign_out();
    redirect('/login.php');
}
$status = effective_status($member);
$messages = [
    'pending' => 'Visit the front desk so staff can activate your membership.',
    'active' => 'Your membership is active. Enjoy your workout!',
    'expired' => 'Your membership has ended. Ask the front desk to renew it.',
    'suspended' => 'Your membership is on hold. Please speak with our staff.',
];
$daysLeft = $status === 'active' && $member['end_date']
    ? (int) (new DateTimeImmutable('today'))->diff(new DateTimeImmutable($member['end_date']))->days
    : null;

$title = 'My membership';
require dirname(__DIR__) . '/views/header.php';
?>
<section class="wrap narrow section">
    <h1>Hello, <?= e($member['first_name']) ?></h1>
    <article class="card membership">
        <div class="row">
            <h2><?= e($member['plan_name']) ?> plan</h2>
            <span class="badge <?= e($status) ?>"><?= e(ucfirst($status)) ?></span>
        </div>
        <p><?= e($messages[$status]) ?></p>
        <dl class="details">
            <div><dt>Member number</dt><dd>RF-<?= str_pad((string) $member['id'], 5, '0', STR_PAD_LEFT) ?></dd></div>
            <div><dt>Plan price</dt><dd><?= e(peso($member['price'])) ?></dd></div>
            <div><dt>Start date</dt><dd><?= e(pretty_date($member['start_date'])) ?></dd></div>
            <div><dt>End date</dt><dd><?= e(pretty_date($member['end_date'])) ?></dd></div>
            <?php if ($daysLeft !== null): ?><div><dt>Days left</dt><dd><?= $daysLeft ?></dd></div><?php endif; ?>
            <div><dt>Email</dt><dd><?= e($member['email']) ?></dd></div>
            <div><dt>Mobile</dt><dd><?= e($member['phone']) ?></dd></div>
        </dl>
    </article>
</section>
<?php require dirname(__DIR__) . '/views/footer.php'; ?>
