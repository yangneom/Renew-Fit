<?php
declare(strict_types=1);

const MAX_ATTEMPTS = 5;
const LOCK_SECONDS = 60;

function sign_in(string $role, int $id, string $name): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = ['role' => $role, 'id' => $id, 'name' => $name];
    unset($_SESSION['failed'], $_SESSION['locked_until'], $_SESSION['csrf']);
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_role(string $role): array
{
    $user = current_user();
    if ($user === null) {
        redirect('/login.php' . ($role === 'staff' ? '?as=staff' : ''));
    }
    if ($user['role'] !== $role) {
        http_response_code(403);
        exit('You do not have access to this page.');
    }
    return $user;
}

/** A small brake on password guessing, kept per browser session. */
function login_is_locked(): bool
{
    return ($_SESSION['locked_until'] ?? 0) > time();
}

function record_failed_login(): void
{
    $_SESSION['failed'] = ($_SESSION['failed'] ?? 0) + 1;
    if ($_SESSION['failed'] >= MAX_ATTEMPTS) {
        $_SESSION['locked_until'] = time() + LOCK_SECONDS;
        $_SESSION['failed'] = 0;
    }
}

function sign_out(): void
{
    $_SESSION = [];
    session_regenerate_id(true);
}
