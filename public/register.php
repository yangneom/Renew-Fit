<?php
require dirname(__DIR__) . '/src/bootstrap.php';
require dirname(__DIR__) . '/views/field.php';

if (current_user() !== null) {
    redirect('/index.php');
}

$values = ['plan_id' => (int) input($_GET, 'plan')];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    foreach (['first_name', 'last_name', 'email', 'phone', 'birthdate', 'plan_id'] as $key) {
        $values[$key] = input($_POST, $key);
    }
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $confirmation = is_string($_POST['password_confirm'] ?? null) ? $_POST['password_confirm'] : '';

    $errors = validate_profile($values, $plans->ids()) + validate_password($password, $confirmation);

    if (!isset($errors['email']) && $members->emailTaken($values['email'])) {
        $errors['email'] = 'This email is already registered.';
    }

    if (!$errors) {
        try {
            $id = $members->create($values, $password);
            sign_in('member', $id, $values['first_name']);
            flash('Welcome! Your registration is saved. Staff will activate your membership.');
            redirect('/member.php');
        } catch (PDOException $error) {
            // 23000 means someone registered the same email a moment earlier.
            if ($error->getCode() !== '23000') {
                throw $error;
            }
            $errors['email'] = 'This email is already registered.';
        }
    }
}

$title = 'Join';
$scripts = ['register'];
require dirname(__DIR__) . '/views/header.php';
?>
<section class="wrap narrow section">
    <h1>Become a member</h1>
    <p class="muted">All fields are required.</p>
    <form class="card form" method="post" id="register-form" novalidate>
        <?= csrf_field() ?>
        <div class="grid two">
            <?php profile_fields($values, $errors, $plans->all()); ?>
            <?php field('password', 'Password', $values, $errors, 'password', 'autocomplete="new-password" maxlength="72"'); ?>
            <?php field('password_confirm', 'Confirm password', $values, $errors, 'password', 'autocomplete="new-password" maxlength="72"'); ?>
        </div>
        <button class="button" type="submit">Create my account</button>
        <p class="muted">Already registered? <a href="/login.php">Sign in</a></p>
    </form>
</section>
<?php require dirname(__DIR__) . '/views/footer.php'; ?>
