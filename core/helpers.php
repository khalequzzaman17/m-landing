<?php

function env(string $key, mixed $default = null): mixed
{
    static $loaded = false;

    if (!$loaded) {
        $path = dirname(__DIR__) . '/.env';
        if (is_file($path)) {
            foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                    continue;
                }
                [$name, $value] = explode('=', $line, 2);
                $_ENV[trim($name)] = parse_env_value($value);
            }
        }
        $loaded = true;
    }

    if (array_key_exists($key, $_ENV)) {
        return $_ENV[$key];
    }

    $value = getenv($key);
    return $value !== false ? $value : $default;
}

function parse_env_value(string $value): string
{
    $value = trim($value);

    if ($value === '') {
        return '';
    }

    $quote = $value[0];
    if (($quote === '"' || $quote === "'") && str_ends_with($value, $quote)) {
        $value = substr($value, 1, -1);
        return $quote === '"'
            ? stripcslashes($value)
            : str_replace("\\'", "'", $value);
    }

    return trim(preg_replace('/\s+#.*$/', '', $value) ?? $value);
}

function env_quote(mixed $value): string
{
    $value = (string)$value;
    return '"' . addcslashes($value, "\\\"\n\r\t") . '"';
}

function config(string $key, mixed $default = null): mixed
{
    static $config;
    $config ??= require dirname(__DIR__) . '/config/config.php';

    $value = $config;
    foreach (explode('.', $key) as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $default;
        }
        $value = $value[$segment];
    }

    if (($key === 'app.name' || $key === 'app.url')
        && class_exists(\App\Models\Setting::class)
        && is_file(dirname(__DIR__) . '/.env')
        && !str_starts_with(current_path(), '/install')) {
        static $resolvingSetting = false;
        if (!$resolvingSetting) {
            $resolvingSetting = true;
            try {
                $settings = (new \App\Models\Setting())->allMap();
                if ($key === 'app.name' && !empty($settings['site_title'])) {
                    return $settings['site_title'];
                }
                if ($key === 'app.url' && !empty($settings['site_url'])) {
                    return rtrim($settings['site_url'], '/');
                }
            } catch (\Throwable) {
                // Fall back to .env config when database is unavailable.
            } finally {
                $resolvingSetting = false;
            }
        }
    }

    return $value;
}

function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    $base = config('app.url', '');
    return $base . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $cleanPath = '/' . ltrim($path, '/');
    $fullPath = dirname(__DIR__) . '/public' . $cleanPath;
    $version = is_file($fullPath) ? (string)filemtime($fullPath) : '1';
    return url($cleanPath) . '?v=' . $version;
}

function is_https(): bool
{
    $https = strtolower((string)($_SERVER['HTTPS'] ?? ''));
    if ($https === 'on' || $https === '1') {
        return true;
    }
    return (int)($_SERVER['SERVER_PORT'] ?? 0) === 443;
}

function validate_http_url(string $url): ?string
{
    $url = trim($url);
    if ($url === '' || preg_match('/[\x00-\x1F\x7F]/', $url)) {
        return null;
    }
    $parts = parse_url($url);
    if (!is_array($parts)) {
        return null;
    }
    $scheme = strtolower($parts['scheme'] ?? '');
    $host = $parts['host'] ?? '';
    if (!in_array($scheme, ['http', 'https'], true) || $host === '') {
        return null;
    }
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return null;
    }
    return $url;
}

function redirect(string $path): never
{
    header('Location: ' . str_replace(["\r", "\n"], '', url($path)));
    exit;
}

function redirect_back(string $fallback = '/'): never
{
    $referer = str_replace(["\r", "\n"], '', trim((string)($_SERVER['HTTP_REFERER'] ?? '')));
    $appHost = strtolower((string)(parse_url(config('app.url', ''), PHP_URL_HOST) ?? ''));

    if ($referer !== '' && validate_http_url($referer) !== null) {
        $refererHost = strtolower((string)(parse_url($referer, PHP_URL_HOST) ?? ''));
        if ($refererHost !== '' && $appHost !== '' && hash_equals($appHost, $refererHost)) {
            header('Location: ' . $referer);
            exit;
        }
    }

    redirect($fallback);
}

function external_redirect(string $url): never
{
    $safeUrl = validate_http_url($url);
    if ($safeUrl === null) {
        render_error(400, 'Invalid redirect', 'This link does not point to a valid http or https URL.');
        exit;
    }

    header('Location: ' . $safeUrl, true, 302);
    exit;
}

function security_headers(): void
{
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data: https:; font-src 'self' data:; connect-src 'self'; frame-ancestors 'self'; base-uri 'self'; form-action 'self'");

    $path = current_path();
    if (str_starts_with($path, '/admin') || $path === '/login' || $path === '/logout' || str_starts_with($path, '/install')) {
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Expires: 0');
    }

    if (is_https() && config('app.env') === 'production' && str_starts_with((string)config('app.url', ''), 'https://')) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

function start_secure_session(int $inactivityTimeout = 31536000, int $absoluteLifetime = 31536000): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.gc_maxlifetime', (string)$absoluteLifetime);

    session_name(config('session.name', 'm_landing_session'));
    session_set_cookie_params([
        'lifetime' => $absoluteLifetime,
        'path' => '/',
        'domain' => '',
        'secure' => is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();

    $now = time();
    if (!isset($_SESSION['_session_created_at'])) {
        $_SESSION['_session_created_at'] = $now;
    }

    $expiredByIdle = isset($_SESSION['_last_activity']) && ($now - (int)$_SESSION['_last_activity']) > $inactivityTimeout;
    $expiredByAge = ($now - (int)$_SESSION['_session_created_at']) > $absoluteLifetime;

    if (isset($_SESSION['user']) && ($expiredByIdle || $expiredByAge)) {
        destroy_session();
        session_start();
        session_regenerate_id(true);
        $_SESSION['_session_created_at'] = $now;
        flash('error', 'Your session expired. Please sign in again.');
    }

    $_SESSION['_last_activity'] = $now;
}

function destroy_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        return;
    }

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'] ?: '/',
            'domain' => $params['domain'] ?: '',
            'secure' => (bool)$params['secure'],
            'httponly' => (bool)$params['httponly'],
            'samesite' => $params['samesite'] ?: 'Lax',
        ]);
    }

    session_destroy();
}

function client_ip(): string
{
    $ip = (string)($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
}

function rate_limit_file(string $bucket): string
{
    $dir = dirname(__DIR__) . '/storage/ratelimit';
    if (!is_dir($dir)) {
        @mkdir($dir, 0750, true);
    }
    return $dir . '/' . hash('sha256', $bucket) . '.json';
}

function rate_limit_check(string $bucket, int $maxAttempts, int $windowSeconds): bool
{
    $file = rate_limit_file($bucket);
    $fp = @fopen($file, 'c+');
    if (!$fp) {
        return true;
    }

    try {
        if (!flock($fp, LOCK_SH)) {
            return true;
        }
        $raw = stream_get_contents($fp);
        $data = is_string($raw) && $raw !== '' ? json_decode($raw, true) : null;
        flock($fp, LOCK_UN);

        if (!is_array($data)) {
            return true;
        }

        $now = time();
        $cutoff = $now - $windowSeconds;
        $hits = array_values(array_filter((array)($data['hits'] ?? []), static fn ($ts): bool => is_int($ts) && $ts > $cutoff));
        return count($hits) < $maxAttempts;
    } finally {
        fclose($fp);
    }
}

function rate_limit_hit(string $bucket, int $windowSeconds): int
{
    $file = rate_limit_file($bucket);
    $fp = @fopen($file, 'c+');
    if (!$fp) {
        return 1;
    }

    try {
        if (!flock($fp, LOCK_EX)) {
            return 1;
        }
        $raw = stream_get_contents($fp);
        $data = is_string($raw) && $raw !== '' ? json_decode($raw, true) : null;
        $now = time();
        $cutoff = $now - $windowSeconds;

        $hits = is_array($data)
            ? array_values(array_filter((array)($data['hits'] ?? []), static fn ($ts): bool => is_int($ts) && $ts > $cutoff))
            : [];
        $hits[] = $now;

        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, json_encode(['hits' => $hits]));
        fflush($fp);
        flock($fp, LOCK_UN);

        return count($hits);
    } finally {
        fclose($fp);
    }
}

function rate_limit_clear(string $bucket): void
{
    $file = rate_limit_file($bucket);
    if (is_file($file)) {
        @unlink($file);
    }
}

function current_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    if ($scriptDir && $scriptDir !== '/' && str_starts_with($path, $scriptDir)) {
        $path = substr($path, strlen($scriptDir)) ?: '/';
    }
    $path = '/' . trim($path, '/');
    return $path === '/' ? '/' : rtrim($path, '/');
}

function active_nav(string $path): string
{
    $current = current_path();
    $active = $path === '/admin'
        ? $current === '/admin'
        : str_starts_with($current, rtrim($path, '/'));

    return $active
        ? 'bg-gradient-to-r from-[#8B5CF6] to-[#A855F7] text-white shadow-lg shadow-[#8B5CF6]/25'
        : 'text-[#A1A1B5] hover:bg-[#1B2038] hover:text-[#F8FAFC]';
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['_csrf_token'] ?? '';
    $sessionToken = $_SESSION['_csrf_token'] ?? '';
    if (!is_string($token) || $token === '' || $sessionToken === '' || !hash_equals($sessionToken, $token)) {
        render_error(419, 'Page expired', 'Your security token is missing or expired. Please go back and try again.');
        exit;
    }
}

function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['_old'][$key] ?? $default;
}

function flash(string $type, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$type] = $message;
        return null;
    }
    $value = $_SESSION['_flash'][$type] ?? null;
    unset($_SESSION['_flash'][$type]);
    return $value;
}

function back_with(array $old = [], array $errors = []): never
{
    $_SESSION['_old'] = $old;
    $_SESSION['_errors'] = $errors;
    redirect_back('/');
}

function errors(): array
{
    $errors = $_SESSION['_errors'] ?? [];
    unset($_SESSION['_errors']);
    return $errors;
}

function auth_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function auth_check(): bool
{
    return auth_user() !== null;
}

function visitor_id(): string
{
    if (empty($_SESSION['_visitor_id'])) {
        $_SESSION['_visitor_id'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['_visitor_id'];
}

function slugify(string $value): string
{
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $value), '-'));
    return $slug !== '' ? $slug : bin2hex(random_bytes(4));
}

function safe_icon(string $icon, string $fallback = 'link'): string
{
    $icon = strtolower(trim($icon));
    return preg_match('/^[a-z0-9-]{1,80}$/', $icon) ? $icon : $fallback;
}

function lucide_icon(?string $icon, string $fallback = 'link'): string
{
    $icon = safe_icon((string)$icon, $fallback);
    $aliases = [
        'github' => 'code-2',
        'gitlab' => 'git-branch',
        'figma' => 'palette',
        'twitter' => 'message-circle',
        'x' => 'message-circle',
        'facebook' => 'share-2',
        'instagram' => 'camera',
        'linkedin' => 'briefcase-business',
        'youtube' => 'play-square',
        'notion' => 'notebook-tabs',
    ];

    return $aliases[$icon] ?? $icon;
}

function category_icon(string $name, string $slug = '', array &$used = []): string
{
    $pool = [
        'globe', 'compass', 'map-pin', 'flag', 'landmark', 'plane', 'building-2',
        'mountain', 'sun', 'anchor', 'navigation', 'ship', 'train-front', 'trees',
        'waves', 'star', 'award', 'crown', 'shield', 'rocket', 'zap', 'cpu',
        'palette', 'wrench', 'users', 'graduation-cap', 'newspaper', 'play-circle',
        'code-2', 'folder-kanban', 'sparkles', 'briefcase', 'book-open', 'layers',
        'flame', 'gem', 'hexagon', 'leaf', 'orbit', 'radar',
    ];

    $key = strtolower(trim($slug !== '' ? $slug : $name));
    $keywordMap = [
        'bangladesh' => 'trees',
        'bd' => 'trees',
        'usa' => 'flag',
        'us' => 'flag',
        'united-states' => 'flag',
        'uk' => 'crown',
        'united-kingdom' => 'crown',
        'india' => 'sun',
        'canada' => 'leaf',
        'germany' => 'cog',
        'france' => 'landmark',
        'japan' => 'orbit',
        'australia' => 'compass',
        'singapore' => 'building-2',
        'uae' => 'gem',
        'dubai' => 'gem',
        'productivity' => 'layers',
        'developer' => 'code-2',
        'design' => 'palette',
        'tools' => 'wrench',
        'social' => 'users',
        'education' => 'graduation-cap',
        'news' => 'newspaper',
        'entertainment' => 'play-circle',
    ];

    $candidate = null;
    foreach ($keywordMap as $needle => $icon) {
        if ($key === $needle || str_contains($key, $needle)) {
            $candidate = $icon;
            break;
        }
    }

    if ($candidate === null) {
        $index = abs(crc32($key)) % count($pool);
        $candidate = $pool[$index];
    }

    if (in_array($candidate, $used, true)) {
        $start = abs(crc32($key)) % count($pool);
        for ($i = 0; $i < count($pool); $i++) {
            $pick = $pool[($start + $i) % count($pool)];
            if (!in_array($pick, $used, true)) {
                $candidate = $pick;
                break;
            }
        }
    }

    $used[] = $candidate;
    return $candidate;
}

function json_safe(mixed $value): string
{
    return json_encode($value, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
}

function format_clicks(int $clicks): string
{
    if ($clicks >= 1000000) {
        return rtrim(rtrim(number_format($clicks / 1000000, 1), '0'), '.') . 'M';
    }
    if ($clicks >= 1000) {
        return rtrim(rtrim(number_format($clicks / 1000, 1), '0'), '.') . 'K';
    }
    return (string)$clicks;
}

function url_host(string $url): string
{
    $host = parse_url($url, PHP_URL_HOST) ?: $url;
    return preg_replace('/^www\./i', '', $host) ?: $host;
}

function render_error(int $status, string $title, string $message): void
{
    http_response_code($status);
    $layoutPath = dirname(__DIR__) . '/app/Views/layouts/app.php';
    $viewPath = dirname(__DIR__) . '/app/Views/errors/error.php';

    ob_start();
    require $viewPath;
    $content = ob_get_clean();
    require $layoutPath;
}
