<?php
declare(strict_types=1);

/** Escapes text before it is printed into HTML. */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

/** Stops any form submission that did not come from this site. */
function require_valid_csrf(): void
{
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(419);
        exit('Your form expired. Go back, refresh the page and try again.');
    }
}

function flash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function take_flash(): ?string
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}

/** Reads one text field from a request, ignoring arrays and extra spaces. */
function input(array $source, string $key): string
{
    $value = $source[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function peso(string|float $amount): string
{
    return '₱' . number_format((float) $amount, 2);
}

function pretty_date(?string $date): string
{
    return $date ? date('M j, Y', strtotime($date)) : 'Not set';
}

/** An active membership whose end date has passed is shown as expired. */
function effective_status(array $member, ?string $today = null): string
{
    $today ??= date('Y-m-d');
    if ($member['status'] === 'active' && $member['end_date'] !== null && $member['end_date'] < $today) {
        return 'expired';
    }
    return $member['status'];
}

/** Adds whole months without spilling over, so Jan 31 + 1 month is the end of February. */
function add_months(string $date, int $months): string
{
    $start = new DateTimeImmutable($date);
    $day = (int) $start->format('j');
    $target = $start->modify('first day of this month')->modify("+{$months} months");
    $lastDay = (int) $target->format('t');
    return $target->setDate((int) $target->format('Y'), (int) $target->format('n'), min($day, $lastDay))->format('Y-m-d');
}
