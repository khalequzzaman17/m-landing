<?php

namespace App\Controllers;

use Core\Controller;
use PDO;
use Throwable;

class InstallerController extends Controller
{
    public function index(): void
    {
        if ($this->isInstalled()) {
            flash('success', 'The application is already installed.');
            redirect('/login');
        }

        $this->view('install/index', [
            'errors' => errors(),
            'installed' => false,
        ], 'layouts/auth');
    }

    public function install(): void
    {
        $bucket = 'install:' . client_ip();
        if (!rate_limit_check($bucket, 5, 900)) {
            render_error(429, 'Too many attempts', 'Too many installation attempts. Please try again later.');
            return;
        }
        rate_limit_hit($bucket, 900);

        if ($this->isInstalled()) {
            flash('success', 'The application is already installed.');
            redirect('/login');
        }

        $lockDir = dirname(__DIR__, 2) . '/storage';
        if (!is_dir($lockDir)) {
            @mkdir($lockDir, 0750, true);
        }
        $lockHandle = @fopen($lockDir . '/install.lock', 'c+');
        if (!$lockHandle || !flock($lockHandle, LOCK_EX | LOCK_NB)) {
            if ($lockHandle) {
                fclose($lockHandle);
            }
            flash('error', 'Installation is already in progress.');
            redirect('/install');
        }

        try {
            if ($this->isInstalled()) {
                flock($lockHandle, LOCK_UN);
                fclose($lockHandle);
                flash('success', 'The application is already installed.');
                redirect('/login');
            }

            $data = [
                'APP_NAME' => trim((string)($_POST['app_name'] ?? 'M Landing')),
                'APP_URL' => rtrim(trim((string)($_POST['app_url'] ?? '')), '/'),
                'DB_HOST' => trim((string)($_POST['db_host'] ?? '127.0.0.1')),
                'DB_PORT' => trim((string)($_POST['db_port'] ?? '3306')),
                'DB_DATABASE' => trim((string)($_POST['db_database'] ?? 'm_landing')),
                'DB_USERNAME' => trim((string)($_POST['db_username'] ?? 'root')),
                'DB_PASSWORD' => (string)($_POST['db_password'] ?? ''),
                'SESSION_NAME' => trim((string)($_POST['session_name'] ?? 'm_landing_session')),
            ];

            $errors = $this->validate($data);
            if ($errors) {
                back_with($_POST, $errors);
            }

            $pdo = new PDO(
                "mysql:host={$data['DB_HOST']};port={$data['DB_PORT']};charset=utf8mb4",
                $data['DB_USERNAME'],
                $data['DB_PASSWORD'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );

            $schemaPath = dirname(__DIR__, 2) . '/database/schema.sql';
            if (!is_file($schemaPath) || is_link($schemaPath)) {
                throw new \RuntimeException('Schema file missing or invalid.');
            }

            $schema = file_get_contents($schemaPath);
            $safeDb = str_replace('`', '``', $data['DB_DATABASE']);
            $schema = preg_replace('/CREATE DATABASE IF NOT EXISTS\s+`?m_landing`?/i', 'CREATE DATABASE IF NOT EXISTS `' . $safeDb . '`', $schema);
            $schema = preg_replace('/USE\s+`?m_landing`?\s*;/i', 'USE `' . $safeDb . '`;', $schema);
            $pdo->exec($schema);
            $this->markInstalled($pdo);

            $this->writeEnvFile($data);
            @file_put_contents($lockDir . '/installed.lock', date('c') . PHP_EOL, LOCK_EX);
        } catch (Throwable $e) {
            error_log('Installer error: ' . $e->getMessage());
            flash('error', 'Installation failed. Verify your database credentials and server configuration.');
            back_with($_POST);
        } finally {
            flock($lockHandle, LOCK_UN);
            fclose($lockHandle);
        }

        rate_limit_clear($bucket);
        flash('success', 'Installation completed. You can now log in.');
        redirect('/login');
    }

    private function validate(array $data): array
    {
        $errors = [];

        if ($data['APP_NAME'] === '' || mb_strlen($data['APP_NAME']) > 120) {
            $errors['app_name'] = 'Application name is required and must be under 120 characters.';
        }
        if (validate_http_url($data['APP_URL']) === null) {
            $errors['app_url'] = 'A valid http or https application URL is required.';
        }
        if ($data['DB_HOST'] === '' || !preg_match('/^[a-zA-Z0-9._:-]+$/', $data['DB_HOST'])) {
            $errors['db_host'] = 'Database host contains invalid characters.';
        }
        if (!ctype_digit($data['DB_PORT']) || (int)$data['DB_PORT'] < 1 || (int)$data['DB_PORT'] > 65535) {
            $errors['db_port'] = 'Database port must be between 1 and 65535.';
        }
        if (!preg_match('/^[a-zA-Z0-9_]{1,64}$/', $data['DB_DATABASE'])) {
            $errors['db_database'] = 'Database name may contain letters, numbers, and underscores only.';
        }
        if ($data['DB_USERNAME'] === '' || preg_match('/[\x00-\x1F\x7F]/', $data['DB_USERNAME'])) {
            $errors['db_username'] = 'Database username is required.';
        }
        if (!preg_match('/^[a-zA-Z0-9_]{1,64}$/', $data['SESSION_NAME'])) {
            $errors['session_name'] = 'Session name may contain letters, numbers, and underscores only.';
        }

        return $errors;
    }

    private function writeEnvFile(array $data): void
    {
        $root = dirname(__DIR__, 2);
        $envPath = $root . '/.env';
        if (is_link($envPath)) {
            throw new \RuntimeException('Refusing to write to symlinked .env.');
        }

        $appKey = 'base64:' . base64_encode(random_bytes(32));
        $content = implode(PHP_EOL, [
            'APP_NAME=' . env_quote($data['APP_NAME']),
            'APP_ENV="production"',
            'APP_KEY=' . env_quote($appKey),
            'APP_DEBUG="false"',
            'APP_URL=' . env_quote($data['APP_URL']),
            '',
            'DB_HOST=' . env_quote($data['DB_HOST']),
            'DB_PORT=' . env_quote($data['DB_PORT']),
            'DB_DATABASE=' . env_quote($data['DB_DATABASE']),
            'DB_USERNAME=' . env_quote($data['DB_USERNAME']),
            'DB_PASSWORD=' . env_quote($data['DB_PASSWORD']),
            '',
            'SESSION_NAME=' . env_quote($data['SESSION_NAME']),
            '',
        ]);

        $tmpPath = $root . '/.env.tmp.' . bin2hex(random_bytes(6));
        if (file_put_contents($tmpPath, $content, LOCK_EX) === false) {
            throw new \RuntimeException('Unable to write temporary environment file.');
        }
        @chmod($tmpPath, 0640);
        if (!rename($tmpPath, $envPath)) {
            @unlink($tmpPath);
            throw new \RuntimeException('Unable to finalize environment file.');
        }
    }

    private function isInstalled(): bool
    {
        $root = dirname(__DIR__, 2);
        if (is_file($root . '/storage/installed.lock')) {
            return true;
        }

        if (is_file($root . '/.env') && env('DB_DATABASE', '') !== '' && env('APP_KEY', '') !== '') {
            return true;
        }

        try {
            $pdo = new PDO(
                'mysql:host=' . config('db.host') . ';port=' . config('db.port') . ';dbname=' . config('db.database') . ';charset=utf8mb4',
                config('db.username'),
                config('db.password'),
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );

            if ($this->hasMigrationLock($pdo)) {
                return true;
            }

            if ($this->hasRequiredData($pdo)) {
                $this->markInstalled($pdo);
                return true;
            }

            return false;
        } catch (Throwable) {
            return false;
        }
    }

    private function hasMigrationLock(PDO $pdo): bool
    {
        try {
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM migrations WHERE migration = :migration');
            $stmt->execute(['migration' => '0001_framework_installation']);
            return (int)$stmt->fetchColumn() > 0;
        } catch (Throwable) {
            return false;
        }
    }

    private function hasRequiredData(PDO $pdo): bool
    {
        try {
            foreach (['users', 'categories', 'links'] as $table) {
                $count = (int)$pdo->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();
                if ($count < 1) {
                    return false;
                }
            }
            return true;
        } catch (Throwable) {
            return false;
        }
    }

    private function markInstalled(PDO $pdo): void
    {
        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS migrations (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                migration VARCHAR(190) NOT NULL UNIQUE,
                batch INT NOT NULL DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )'
        );

        $stmt = $pdo->prepare('INSERT IGNORE INTO migrations (migration, batch) VALUES (:migration, 1)');
        $stmt->execute(['migration' => '0001_framework_installation']);
    }
}
