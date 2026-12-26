<?php
require dirname(__DIR__) . '/src/bootstrap.php';

$asStaff = input($_GET, 'as') === 'staff';
$identifier = '';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $identifier = input($_POST, 'identifier');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    if (login_is_locked()) {
        $error = 'Too many attempts. Wait a minute, then try again.';
    } else {
        if ($asStaff) {
            $statement = $db->prepare('SELECT * FROM staff WHERE username = ?');
            $statement->execute([$identifier]);
            $account = $statement->fetch() ?: null;
        } else {
            $account = $members->findByEmail($identifier);
        }

        if ($account && $account['password_hash'] && password_verify($password, $account['password_hash'])) {
            sign_in($asStaff ? 'staff' : 'member', (int) $account['id'], $account[$asStaff ? 'full_name' : 'first_name']);
            redirect($asStaff ? '/admin/members.php' : '/member.php');
        }
        record_failed_login();
        // The same message either way, so it does not reveal which accounts exist.
        $error = 'Those sign-in details do not match.';
    }
}

$title = 'Sign in';
require dirname(__DIR__) . '/views/header.php';
?>
<section class="wrap slim section">
    <h1><?= $asStaff ? 'Staff sign in' : 'Member sign in' ?></h1>
    <nav class="tabs" aria-label="Account type">
        <a href="/login.php" <?= $asStaff ? '' : 'aria-current="page"' ?>>Member</a>
        <a href="/login.php?as=staff" <?= $asStaff ? 'aria-current="page"' : '' ?>>Staff</a>
    </nav>
    <form class="card form" method="post">
        <?= csrf_field() ?>
        <?php if ($error): ?><p class="notice danger" role="alert"><?= e($error) ?></p><?php endif; ?>
        <div class="field">
            <label for="identifier"><?= $asStaff ? 'Username' : 'Email' ?></label>
            <input id="identifier" name="identifier" type="<?= $asStaff ? 'text' : 'email' ?>" value="<?= e($identifier) ?>" autocomplete="username" required>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
        </div>
        <button class="button" type="submit">Sign in</button>
    </form>
</section>
<?php require dirname(__DIR__) . '/views/footer.php'; ?>
