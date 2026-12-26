<?php
require dirname(__DIR__, 2) . '/src/bootstrap.php';
require dirname(__DIR__, 2) . '/views/field.php';

require_role('staff');

$id = (int) input($_GET, 'id');
$member = $members->find($id);
if ($member === null) {
    http_response_code(404);
    exit('Member not found.');
}

$values = $member;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    foreach (['first_name', 'last_name', 'email', 'phone', 'birthdate', 'plan_id'] as $key) {
        $values[$key] = input($_POST, $key);
    }
    $errors = validate_profile($values, $plans->ids());
    if (!isset($errors['email']) && $members->emailTaken($values['email'], $id)) {
        $errors['email'] = 'Another member already uses this email.';
    }
    if (!$errors) {
        $members->update($id, $values);
        flash('Member information saved.');
        redirect('/admin/member.php?id=' . $id);
    }
}

$title = 'Edit member';
$styles = ['admin'];
$scripts = ['register'];
require dirname(__DIR__, 2) . '/views/header.php';
?>
<section class="wrap narrow section">
    <h1>Edit member</h1>
    <form class="card form" method="post" id="register-form" novalidate>
        <?= csrf_field() ?>
        <div class="grid two"><?php profile_fields($values, $errors, $plans->all()); ?></div>
        <div class="actions">
            <button class="button" type="submit">Save changes</button>
            <a href="/admin/member.php?id=<?= $id ?>">Cancel</a>
        </div>
    </form>
</section>
<?php require dirname(__DIR__, 2) . '/views/footer.php'; ?>
