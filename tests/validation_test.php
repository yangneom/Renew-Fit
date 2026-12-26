<?php
declare(strict_types=1);

// Unit tests that need no database: php tests/validation_test.php
require dirname(__DIR__) . '/src/helpers.php';
require dirname(__DIR__) . '/src/validation.php';

$failed = 0;
$total = 0;
function check(string $name, bool $passed): void
{
    global $failed, $total;
    $total++;
    if (!$passed) {
        $failed++;
        echo "FAIL  $name\n";
    } else {
        echo "ok    $name\n";
    }
}

$today = '2026-06-15';
$valid = ['first_name' => 'Ana', 'last_name' => "O'Neil-Cruz", 'email' => 'ana@example.com',
          'phone' => '0917 123 4567', 'birthdate' => '2000-01-31', 'plan_id' => '1'];
$errorsFor = fn (array $changes) => validate_profile(array_merge($valid, $changes), [1, 2], $today);

check('a complete profile passes', $errorsFor([]) === []);
check('a blank name is rejected', isset($errorsFor(['first_name' => ''])['first_name']));
check('markup in a name is rejected', isset($errorsFor(['last_name' => '<b>x</b>'])['last_name']));
check('a bad email is rejected', isset($errorsFor(['email' => 'ana@'])['email']));
check('a short mobile number is rejected', isset($errorsFor(['phone' => '0917'])['phone']));
check('+63 numbers are converted', normalize_phone('+63 917-123-4567') === '09171234567');
check('an impossible date is rejected', isset($errorsFor(['birthdate' => '2001-02-30'])['birthdate']));
check('under 16 is rejected', isset($errorsFor(['birthdate' => '2012-01-01'])['birthdate']));
check('exactly 16 is accepted', $errorsFor(['birthdate' => '2010-06-15']) === []);
check('an unknown plan is rejected', isset($errorsFor(['plan_id' => '9'])['plan_id']));
check('a weak password is rejected', isset(validate_password('password', 'password')['password']));
check('mismatched passwords are rejected', isset(validate_password('secret123', 'secret124')['password_confirm']));
check('month ends do not overflow', add_months('2026-01-31', 1) === '2026-02-28');
check('a year is added correctly', add_months('2026-03-10', 12) === '2027-03-10');
check('past end date shows expired', effective_status(['status' => 'active', 'end_date' => '2026-06-14'], $today) === 'expired');
check('end date today is still active', effective_status(['status' => 'active', 'end_date' => $today], $today) === 'active');

echo "\n" . ($total - $failed) . "/$total passed\n";
exit($failed ? 1 : 0);
