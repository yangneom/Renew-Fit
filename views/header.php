<?php
/** Expects $title, and optionally $styles (extra stylesheet names). */
$user = current_user();
$notice = take_flash();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · Renew-Fit</title>
    <link rel="icon" href="/assets/img/logo.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/assets/css/base.css">
    <?php foreach ($styles ?? [] as $style): ?>
    <link rel="stylesheet" href="/assets/css/<?= e($style) ?>.css">
    <?php endforeach; ?>
</head>
<body>
<header class="site-header">
    <div class="wrap nav">
        <a class="brand" href="/index.php"><img src="/assets/img/logo.svg" alt="" width="32" height="32">Renew-Fit</a>
        <nav aria-label="Main">
            <?php if ($user === null): ?>
                <a href="/index.php#plans">Plans</a>
                <a href="/login.php">Sign in</a>
                <a class="button small" href="/register.php">Join now</a>
            <?php else: ?>
                <a href="<?= $user['role'] === 'staff' ? '/admin/members.php' : '/member.php' ?>">
                    <?= $user['role'] === 'staff' ? 'Members' : 'My membership' ?>
                </a>
                <form method="post" action="/logout.php">
                    <?= csrf_field() ?>
                    <button class="button small ghost" type="submit">Sign out</button>
                </form>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main>
<?php if ($notice !== null): ?>
    <div class="wrap"><p class="notice" role="status"><?= e($notice) ?></p></div>
<?php endif; ?>
