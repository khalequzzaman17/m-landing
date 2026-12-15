<?php

declare(strict_types=1);

require dirname(__DIR__) . '/core/helpers.php';

ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
$logDir = dirname(__DIR__) . '/storage/logs';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0750, true);
}
if (is_dir($logDir) && is_writable($logDir)) {
    ini_set('error_log', $logDir . '/app.log');
}

spl_autoload_register(function (string $class): void {
    $prefixes = [
        'Core\\' => dirname(__DIR__) . '/core/',
        'App\\Controllers\\' => dirname(__DIR__) . '/app/Controllers/',
        'App\\Middleware\\' => dirname(__DIR__) . '/app/Middleware/',
        'App\\Models\\' => dirname(__DIR__) . '/app/Models/',
    ];

    foreach ($prefixes as $prefix => $baseDir) {
        if (str_starts_with($class, $prefix)) {
            $relative = substr($class, strlen($prefix));
            $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
            if (is_file($file)) {
                require $file;
            }
        }
    }
});

security_headers();
start_secure_session();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && !str_starts_with(current_path(), '/install')) {
    (new App\Models\Visit())->record(current_path());
}

$router = new Core\Router();
require dirname(__DIR__) . '/routes/web.php';

try {
    $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (Throwable $e) {
    error_log(sprintf('[%s] %s in %s:%d', get_class($e), $e->getMessage(), basename($e->getFile()), $e->getLine()));
    $message = (config('app.debug') && config('app.env') === 'local' && !($e instanceof PDOException))
        ? $e->getMessage()
        : 'Something went wrong while handling your request.';
    render_error(500, 'Server error', $message);
}
