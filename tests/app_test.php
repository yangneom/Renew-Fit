<?php
declare(strict_types=1);

// End-to-end test against a running copy of the app and a throwaway database.
// Usage: STAFF_PASSWORD=... php tests/app_test.php http://127.0.0.1:8000
// The "tester" staff account must exist. The test adds one member each run.

$base = rtrim($argv[1] ?? 'http://127.0.0.1:8000', '/');
$staffPassword = getenv('STAFF_PASSWORD') ?: exit("Set STAFF_PASSWORD first.\n");
$failed = 0;
$total = 0;

function check(string $name, bool $passed): void
{
    global $failed, $total;
    $total++;
    $failed += $passed ? 0 : 1;
    echo ($passed ? 'ok    ' : 'FAIL  ') . $name . "\n";
}

/** A tiny browser: keeps cookies and follows redirects itself. */
final class Browser
{
    private array $cookies = [];
    public string $body = '';
    public int $status = 0;
    public string $path = '';

    public function __construct(private string $base)
    {
    }

    public function get(string $path): void
    {
        $this->send('GET', $path);
    }

    /** Posts a form, adding the CSRF token from the page last loaded. */
    public function post(string $path, array $data, bool $withToken = true): void
    {
        if ($withToken && preg_match('/name="csrf" value="([a-f0-9]+)"/', $this->body, $match)) {
            $data['csrf'] = $match[1];
        }
        $this->send('POST', $path, http_build_query($data));
    }

    private function send(string $method, string $path, string $content = ''): void
    {
        $headers = "Content-Type: application/x-www-form-urlencoded\r\n";
        if ($this->cookies) {
            $headers .= 'Cookie: ' . http_build_query($this->cookies, '', '; ') . "\r\n";
        }
        $context = stream_context_create(['http' => [
            'method' => $method, 'header' => $headers, 'content' => $content,
            'follow_location' => 0, 'ignore_errors' => true,
        ]]);
        $this->body = (string) file_get_contents($this->base . $path, false, $context);
        $this->path = $path;
        $location = null;
        foreach ($http_response_header as $header) {
            if (preg_match('#^HTTP/\S+ (\d+)#', $header, $m)) {
                $this->status = (int) $m[1];
            } elseif (preg_match('/^Set-Cookie: ([^=]+)=([^;]*)/i', $header, $m)) {
                $this->cookies[$m[1]] = $m[2];
            } elseif (preg_match('/^Location: (.+)$/i', $header, $m)) {
                $location = trim($m[1]);
            }
        }
        if ($location !== null) {
            $this->send('GET', $location);
        }
    }

    public function sees(string $text): bool
    {
        return str_contains($this->body, $text);
    }
}

$email = 'test.' . bin2hex(random_bytes(4)) . '@example.com';
$password = 'Trial' . random_int(100000, 999999);
$profile = ['first_name' => 'Testa', 'last_name' => 'Member', 'email' => $email,
            'phone' => '09171234567', 'birthdate' => '2000-04-05', 'plan_id' => '2'];

$guest = new Browser($base);
$guest->get('/index.php');
check('landing page lists the plans', $guest->status === 200 && $guest->sees('Momentum') && $guest->sees('Renewal'));
$guest->get('/admin/members.php');
check('guests are sent to sign in from admin pages', $guest->sees('Staff sign in'));
$guest->get('/register.php');
$guest->post('/register.php', $profile + ['password' => 'x', 'password_confirm' => 'y']);
check('invalid registration shows errors', $guest->sees('do not match'));
$guest->post('/register.php', $profile, false);
check('a form without a CSRF token is refused', $guest->status === 419);

$member = new Browser($base);
$member->get('/register.php');
$member->post('/register.php', $profile + ['password' => $password, 'password_confirm' => $password]);
check('registration opens the membership page', $member->sees('Hello, Testa') && $member->sees('Pending'));
$member->get('/admin/members.php');
check('members cannot open admin pages', $member->status === 403);
$member->get('/member.php');
$member->post('/logout.php', []);
check('sign out works', $member->sees('You have signed out'));
$member->get('/login.php');
$member->post('/login.php', ['identifier' => $email, 'password' => 'wrong-pass1']);
check('a wrong password is refused', $member->sees('do not match'));
$member->post('/login.php', ['identifier' => $email, 'password' => $password]);
check('member can sign in', $member->sees('Hello, Testa'));

$other = new Browser($base);
$other->get('/register.php');
$other->post('/register.php', $profile + ['password' => $password, 'password_confirm' => $password]);
check('a duplicate email is refused', $other->sees('already registered'));

$staff = new Browser($base);
$staff->get('/login.php?as=staff');
$staff->post('/login.php?as=staff', ['identifier' => 'tester', 'password' => $staffPassword]);
check('staff can sign in', $staff->sees('<h1>Members</h1>'));
$staff->get('/admin/members.php?q=' . urlencode($email));
check('search finds the new member', $staff->sees('Testa Member') && $staff->sees('1 member<'));
preg_match('/member\.php\?id=(\d+)/', $staff->body, $match);
$id = $match[1] ?? '0';
$staff->get('/admin/members.php?q=' . urlencode("' OR 1=1 --"));
check('SQL injection text matches nothing', $staff->sees('No members match'));
$staff->get('/admin/members.php?q=%25');
check('a % sign is searched literally', $staff->sees('No members match'));

$page = "/admin/member.php?id=$id";
$staff->get($page);
$staff->post($page, ['action' => 'activate']);
check('staff can activate a membership', $staff->sees('Membership activated') && $staff->sees('badge active'));
$staff->post($page, ['action' => 'suspend']);
check('staff can suspend', $staff->sees('badge suspended'));
$staff->post($page, ['action' => 'activate']);
check('a suspended account cannot be renewed directly', $staff->sees('not available'));
$staff->post($page, ['action' => 'reactivate']);
check('staff can lift a suspension', $staff->sees('badge active'));

$edit = "/admin/edit.php?id=$id";
$staff->get($edit);
$staff->post($edit, array_merge($profile, ['phone' => '123']));
check('invalid edits are refused', $staff->sees('Enter a mobile number'));
$staff->post($edit, array_merge($profile, ['first_name' => 'Renamed', 'phone' => '+639181112222']));
check('edits are saved', $staff->sees('Renamed Member') && $staff->sees('09181112222'));

$member->get('/member.php');
check('member sees the updated status', $member->sees('Hello, Renamed') && $member->sees('badge active'));

$guesser = new Browser($base);
$guesser->get('/login.php');
for ($i = 0; $i < 6; $i++) {
    $guesser->post('/login.php', ['identifier' => $email, 'password' => 'nope12345']);
}
check('repeated failures are slowed down', $guesser->sees('Too many attempts'));

echo "\n" . ($total - $failed) . "/$total passed\n";
exit($failed ? 1 : 0);
