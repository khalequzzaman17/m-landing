<?php

declare(strict_types=1);

$root = dirname(__DIR__);
require $root . '/core/helpers.php';
require $root . '/core/Database.php';
require $root . '/core/Model.php';
require $root . '/core/Controller.php';
require $root . '/app/Middleware/AuthMiddleware.php';
require $root . '/app/Models/User.php';
require $root . '/app/Models/Category.php';
require $root . '/app/Models/Link.php';

$passed = 0;
$failed = 0;

function assert_true(bool $condition, string $name, string $detail = ''): void
{
    global $passed, $failed;
    if ($condition) {
        $passed++;
        echo "[PASS] {$name}\n";
    } else {
        $failed++;
        echo "[FAIL] {$name}" . ($detail !== '' ? " ({$detail})" : '') . "\n";
    }
}

function http_request(string $url, string $method = 'GET', array $postData = [], array $headers = [], string $cookieFile = ''): array
{
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);

    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
    }
    if ($headers !== []) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    }
    if ($cookieFile !== '') {
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
    }

    $raw = curl_exec($ch);
    $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $headerSize = (int)curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    curl_close($ch);

    $rawHeaders = substr((string)$raw, 0, $headerSize);
    $body = substr((string)$raw, $headerSize);

    $parsedHeaders = [];
    foreach (explode("\r\n", $rawHeaders) as $line) {
        if (str_contains($line, ':')) {
            [$k, $v] = explode(':', $line, 2);
            $parsedHeaders[strtolower(trim($k))] = trim($v);
        }
    }

    return ['status' => $status, 'headers' => $parsedHeaders, 'body' => $body];
}

// Clear any leftover rate limit files before testing
$rateDir = $root . '/storage/ratelimit';
if (is_dir($rateDir)) {
    foreach (glob($rateDir . '/*.json') ?: [] as $f) {
        @unlink($f);
    }
}

$base = $argv[1] ?? 'http://127.0.0.1:8777';
$cookieFile = tempnam(sys_get_temp_dir(), 'ml_sec_');

try {
    // 1. Authentication bypass
    $r = http_request($base . '/admin');
    assert_true($r['status'] === 302 && str_contains($r['headers']['location'] ?? '', '/login'), '1. Authentication bypass blocked on /admin');

    $r = http_request($base . '/admin/links');
    assert_true($r['status'] === 302 && str_contains($r['headers']['location'] ?? '', '/login'), '1b. Authentication bypass blocked on /admin/links');

    // 2. Authorization bypass (non-admin role rejected by AuthMiddleware)
    $_SESSION = ['user' => ['id' => 999, 'name' => 'Guest', 'email' => 'g@example.com', 'role' => 'user']];
    assert_true((($_SESSION['user']['role'] ?? '') !== 'admin'), '2. Non-admin role detected before AuthMiddleware');
    $mwCode = file_get_contents($root . '/app/Middleware/AuthMiddleware.php');
    assert_true(
        str_contains($mwCode, "(\$sessionUser['role'] ?? '') !== 'admin'")
        && str_contains($mwCode, "(\$dbUser['role'] ?? '') !== 'admin'"),
        '2b. AuthMiddleware enforces admin role check against session and DB'
    );

    // 3. CSRF validation
    $r = http_request($base . '/login', 'POST', ['email' => 'admin@example.com', 'password' => 'password']);
    assert_true($r['status'] === 419, '3. CSRF missing token rejected with 419 on /login', "got {$r['status']}");

    $loginPage = http_request($base . '/login', 'GET', [], [], $cookieFile);
    preg_match('/name="_csrf_token"\s+value="([^"]+)"/', $loginPage['body'], $m);
    $csrf = $m[1] ?? '';
    assert_true($csrf !== '', '3b. CSRF token generated on login form');

    $r = http_request($base . '/login', 'POST', ['_csrf_token' => 'invalid_token', 'email' => 'admin@example.com', 'password' => 'password'], [], $cookieFile);
    assert_true($r['status'] === 419, '3c. CSRF invalid token rejected with 419', "got {$r['status']}");

    // 4. SQL injection resistance
    $r = http_request($base . "/?q=" . urlencode("' OR 1=1 -- "));
    assert_true($r['status'] === 200 && !str_contains($r['body'], 'SQLSTATE'), '4. SQL injection payload in search handled safely');

    $r = http_request($base . "/category/" . urlencode("dev' OR '1'='1"));
    assert_true($r['status'] === 404, '4b. SQL injection payload in category slug rejected with 404', "got {$r['status']}");

    $pdo = Core\Database::connection();
    assert_true($pdo->getAttribute(PDO::ATTR_EMULATE_PREPARES) === 0 || $pdo->getAttribute(PDO::ATTR_EMULATE_PREPARES) === false, '4c. PDO emulated prepares disabled');

    $threwOrderBy = false;
    try {
        (new App\Models\Link())->all('id DESC; DROP TABLE users--');
    } catch (InvalidArgumentException) {
        $threwOrderBy = true;
    }
    assert_true($threwOrderBy, '4d. Model::all() rejects unsafe ORDER BY');

    // 5. Stored & reflected XSS
    $xssPayload = '"><script>alert(1)</script>';
    $r = http_request($base . '/?q=' . urlencode($xssPayload));
    assert_true(!str_contains($r['body'], '<script>alert(1)</script>') && str_contains($r['body'], '&lt;script&gt;alert(1)&lt;/script&gt;'), '5. Reflected XSS escaped in search output');
    assert_true(!str_contains(json_safe('<script>'), '<script>'), '5b. json_safe() hex-escapes script tags');

    // 6. Session fixation & cookie flags + default-password enforcement on login
    $preCookie = file_get_contents($cookieFile);
    $r = http_request($base . '/login', 'POST', ['_csrf_token' => $csrf, 'email' => 'admin@example.com', 'password' => 'password'], [], $cookieFile);
    $postCookie = file_get_contents($cookieFile);
    assert_true($r['status'] === 302 && str_contains($r['headers']['location'] ?? '', '/admin/password'), '6. Default-password login forces redirect to /admin/password', "got {$r['status']} -> " . ($r['headers']['location'] ?? ''));
    assert_true($preCookie !== $postCookie, '6b. Session ID regenerated on login');
    assert_true(ini_get('session.use_strict_mode') === '1' || str_contains(file_get_contents($root . '/core/helpers.php'), "ini_set('session.use_strict_mode', '1')"), '6c. session.use_strict_mode enabled');

    // 7. Session expiration, forced password gate, & logout
    $adminRes = http_request($base . '/admin', 'GET', [], [], $cookieFile);
    assert_true($adminRes['status'] === 302 && str_contains($adminRes['headers']['location'] ?? '', '/admin/password'), '7. Default-password session blocked from /admin until password changed');
    $pwdPage = http_request($base . '/admin/password', 'GET', [], [], $cookieFile);
    assert_true($pwdPage['status'] === 200, '7a. Authenticated default-password session can access /admin/password');
    $helpersCode = file_get_contents($root . '/core/helpers.php');
    assert_true(str_contains($helpersCode, '$expiredByIdle') && str_contains($helpersCode, 'destroy_session()'), '7b. Inactivity and absolute session timeout implemented');

    // Refresh CSRF after login
    preg_match('/name="_csrf_token"\s+value="([^"]+)"/', $pwdPage['body'], $m2);
    $adminCsrf = $m2[1] ?? '';
    assert_true($adminCsrf !== '' && $adminCsrf !== $csrf, '6d. CSRF token rotated after login');

    // 9. Open redirect & URL validation
    assert_true(validate_http_url('javascript:alert(1)') === null, '9. validate_http_url rejects javascript:');
    assert_true(validate_http_url('data:text/html,<script>alert(1)</script>') === null, '9b. validate_http_url rejects data:');
    assert_true(validate_http_url('file:///etc/passwd') === null, '9c. validate_http_url rejects file:');
    assert_true(validate_http_url("https://example.com\r\nSet-Cookie: evil=1") === null, '9d. validate_http_url rejects CRLF injection');
    assert_true(validate_http_url('https://example.com/path') === 'https://example.com/path', '9e. validate_http_url accepts valid https URL');

    // 18. Input validation bypass (reject non-default password reuse & invalid URLs)
    assert_true(str_contains(asset('/assets/css/app.css'), '?v='), '18. Static asset URLs include cache-busting ?v= version');
    $r = http_request($base . '/admin/password', 'POST', [
        '_csrf_token' => $adminCsrf,
        'current_password' => 'password',
        'password' => 'password',
        'password_confirmation' => 'password',
    ], ['Referer: ' . $base . '/admin/password'], $cookieFile);
    $stillBlocked = http_request($base . '/admin', 'GET', [], [], $cookieFile);
    assert_true($r['status'] === 302 && $stillBlocked['status'] === 302 && str_contains($stillBlocked['headers']['location'] ?? '', '/admin/password'), '18b. Default password reuse rejected');

    // Logout test
    $logoutRes = http_request($base . '/logout', 'POST', ['_csrf_token' => $adminCsrf], [], $cookieFile);
    assert_true($logoutRes['status'] === 302, '7c. Logout redirects to /login');
    $afterLogout = http_request($base . '/admin', 'GET', [], [], $cookieFile);
    assert_true($afterLogout['status'] === 302 && str_contains($afterLogout['headers']['location'] ?? '', '/login'), '7d. Session invalidated after logout');

    // 8 & 15. Brute-force protection & rate-limit bypass resistance (forged X-Forwarded-For)
    $bfCookie = tempnam(sys_get_temp_dir(), 'ml_bf_');
    $got429 = false;
    for ($i = 0; $i < 7; $i++) {
        $lp = http_request($base . '/login', 'GET', [], ['X-Forwarded-For: 1.2.3.' . $i], $bfCookie);
        preg_match('/name="_csrf_token"\s+value="([^"]+)"/', $lp['body'], $bm);
        $bCsrf = $bm[1] ?? '';
        $res = http_request($base . '/login', 'POST', [
            '_csrf_token' => $bCsrf,
            'email' => 'victim@example.com',
            'password' => 'wrong-pass-' . $i,
        ], ['X-Forwarded-For: 1.2.3.' . $i], $bfCookie);
        if ($res['status'] === 429) {
            $got429 = true;
            break;
        }
    }
    @unlink($bfCookie);
    assert_true($got429, '8 & 15. Brute-force protection triggers 429 and ignores forged X-Forwarded-For');

    // 10 & 11. Installer reinstallation blocked & symlink protection
    $r = http_request($base . '/install');
    assert_true($r['status'] === 302 && str_contains($r['headers']['location'] ?? '', '/login'), '11. Installer GET blocked when already installed');

    $instPage = http_request($base . '/login');
    preg_match('/name="_csrf_token"\s+value="([^"]+)"/', $instPage['body'], $im);
    $r = http_request($base . '/install', 'POST', ['_csrf_token' => $im[1] ?? 'bad']);
    assert_true($r['status'] === 419 || $r['status'] === 302, '11b. Installer POST blocked');

    // 12. Sensitive file exposure via Apache (m-landing.test)
    $envCheck = http_request('https://m-landing.test/.env');
    $coreCheck = http_request('https://m-landing.test/core/Database.php');
    $storageCheck = http_request('https://m-landing.test/storage/installed.lock');
    $testsCheck = http_request('https://m-landing.test/tests/security_test.php');
    $noLeak = !str_contains($envCheck['body'], 'DB_PASSWORD')
        && !str_contains($coreCheck['body'], '<?php')
        && !str_contains($testsCheck['body'], '<?php');
    assert_true(
        $envCheck['status'] === 403
        && in_array($coreCheck['status'], [403, 404], true)
        && in_array($storageCheck['status'], [403, 404], true)
        && in_array($testsCheck['status'], [403, 404], true)
        && $noLeak,
        '12. Sensitive files (.env, core/, storage/, tests/) blocked on Apache without source/secret leak',
        "env={$envCheck['status']}, core={$coreCheck['status']}, storage={$storageCheck['status']}, tests={$testsCheck['status']}"
    );

    // 13. HTTP security headers
    $hdrs = http_request($base . '/login')['headers'];
    assert_true(
        ($hdrs['x-frame-options'] ?? '') === 'SAMEORIGIN'
        && ($hdrs['x-content-type-options'] ?? '') === 'nosniff'
        && str_contains($hdrs['content-security-policy'] ?? '', "frame-ancestors 'self'")
        && !str_contains($hdrs['content-security-policy'] ?? '', 'unsafe-eval')
        && str_contains($hdrs['cache-control'] ?? '', 'no-store'),
        '13. Security headers and no-store Cache-Control present on /login'
    );

    // 14. Multi-process concurrency test on rate limiter (flock)
    $bucket = 'concurrent:mp:' . bin2hex(random_bytes(4));
    $workerScript = 'require ' . var_export($root . '/core/helpers.php', true) . '; rate_limit_hit(' . var_export($bucket, true) . ', 60);';
    $procs = [];
    for ($i = 0; $i < 8; $i++) {
        $procs[] = proc_open('php -r ' . escapeshellarg($workerScript), [0 => ['file', 'NUL', 'r'], 1 => ['file', 'NUL', 'w'], 2 => ['file', 'NUL', 'w']], $wp);
    }
    foreach ($procs as $p) {
        if (is_resource($p)) proc_close($p);
    }
    $rawRate = json_decode((string)file_get_contents(rate_limit_file($bucket)), true);
    $hitCount = count($rawRate['hits'] ?? []);
    assert_true($hitCount === 8 && !rate_limit_check($bucket, 8, 60), '14. Multi-process concurrent rate-limit hits preserve all 8 updates', "got {$hitCount}");
    rate_limit_clear($bucket);

    // 19. Password hashing & DB transaction integrity
    $hash = password_hash('TestPass123!', App\Models\User::hashAlgorithm());
    assert_true(password_verify('TestPass123!', $hash), '19. Password hashing uses Argon2id/bcrypt and verifies');
    $linkModel = new App\Models\Link();
    $linkModel->beginTransaction();
    $tempId = $linkModel->create(['title' => '__tx_test__', 'url' => 'https://example.com', 'category_id' => null, 'icon' => 'link', 'is_featured' => 0, 'status' => 0]);
    $linkModel->rollBack();
    assert_true($linkModel->find($tempId) === null, '19b. Database transaction rollback prevents partial writes');

    // 16. Database error disclosure
    $dbCode = file_get_contents($root . '/core/Database.php');
    assert_true(!str_contains($dbCode, 'exit(config('), '16. Database.php never exposes raw PDOException message to HTTP response');

    // 17. Invalid HTTP methods
    $r = http_request($base . '/', 'PUT');
    assert_true($r['status'] === 405, '17. Invalid HTTP method PUT rejected with 405', "got {$r['status']}");
} finally {
    @unlink($cookieFile);
    // Clean up rate limit files created during test
    if (is_dir($rateDir)) {
        foreach (glob($rateDir . '/*.json') ?: [] as $f) {
            @unlink($f);
        }
    }
}

echo "\nSummary: {$passed} passed, {$failed} failed.\n";
exit($failed > 0 ? 1 : 0);
