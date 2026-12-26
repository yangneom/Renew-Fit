<?php
declare(strict_types=1);

const MINIMUM_AGE = 16;

/** Accepts 09XXXXXXXXX or +639XXXXXXXXX, with optional spaces and dashes. */
function normalize_phone(string $phone): ?string
{
    $digits = preg_replace('/[\s\-]/', '', $phone);
    if (preg_match('/^\+639\d{9}$/', $digits)) {
        return '0' . substr($digits, 3);
    }
    return preg_match('/^09\d{9}$/', $digits) ? $digits : null;
}

/** Checks the fields shared by registration and staff editing. */
function validate_profile(array $data, array $planIds, ?string $today = null): array
{
    $errors = [];
    $today ??= date('Y-m-d');

    foreach (['first_name' => 'First name', 'last_name' => 'Last name'] as $key => $label) {
        if (!preg_match("/^[\p{L}][\p{L} .'\-]{0,59}$/u", $data[$key] ?? '')) {
            $errors[$key] = "$label is required and may contain letters, spaces, dots, apostrophes and hyphens.";
        }
    }

    $email = $data['email'] ?? '';
    if (strlen($email) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }

    if (normalize_phone($data['phone'] ?? '') === null) {
        $errors['phone'] = 'Enter a mobile number such as 0917 123 4567.';
    }

    $birthdate = $data['birthdate'] ?? '';
    $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $birthdate);
    if (!$parsed || $parsed->format('Y-m-d') !== $birthdate) {
        $errors['birthdate'] = 'Enter your date of birth.';
    } else {
        $age = $parsed->diff(new DateTimeImmutable($today));
        if ($age->invert === 1 || $age->y < MINIMUM_AGE || $age->y > 100) {
            $errors['birthdate'] = 'Members must be between ' . MINIMUM_AGE . ' and 100 years old.';
        }
    }

    if (!in_array((int) ($data['plan_id'] ?? 0), $planIds, true)) {
        $errors['plan_id'] = 'Choose a membership plan.';
    }

    return $errors;
}

function validate_password(string $password, string $confirmation): array
{
    $errors = [];
    // bcrypt only reads the first 72 bytes, so longer passwords are refused.
    if (strlen($password) < 8 || strlen($password) > 72 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
        $errors['password'] = 'Use 8 to 72 characters with at least one letter and one number.';
    }
    if ($password !== $confirmation) {
        $errors['password_confirm'] = 'The passwords do not match.';
    }
    return $errors;
}
