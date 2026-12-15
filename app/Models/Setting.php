<?php

namespace App\Models;

use Core\Model;
use Throwable;

class Setting extends Model
{
    public const TEMPLATES = [
        'modern' => 'Modern Directory',
        'classic' => 'Classic Centered',
        'bento' => 'Bento Grid',
        'minimal' => 'Minimal Bio',
    ];

    protected string $table = 'settings';
    protected array $fillable = ['setting_key', 'setting_value'];
    private static ?array $cache = null;

    public function get(string $key, string $default = ''): string
    {
        $all = $this->allMap();
        return array_key_exists($key, $all) ? (string)$all[$key] : $default;
    }

    public function allMap(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }

        try {
            $stmt = $this->db->query('SELECT setting_key, setting_value FROM settings');
            $map = [];
            foreach ($stmt->fetchAll() as $row) {
                $map[$row['setting_key']] = (string)($row['setting_value'] ?? '');
            }
            self::$cache = $map;
            return $map;
        } catch (Throwable) {
            $this->ensureTable();
            return self::$cache ?? [];
        }
    }

    public function set(string $key, string $value): void
    {
        try {
            $this->upsertSetting($key, $value);
        } catch (Throwable) {
            $this->ensureTable();
            $this->upsertSetting($key, $value);
        }

        if (self::$cache !== null) {
            self::$cache[$key] = $value;
        }
    }

    private function upsertSetting(string $key, string $value): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO settings (setting_key, setting_value)
             VALUES (:setting_key, :setting_value)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
        );
        $stmt->execute([
            'setting_key' => $key,
            'setting_value' => $value,
        ]);
    }

    private function ensureTable(): void
    {
        $this->db->exec(
            'CREATE TABLE IF NOT EXISTS settings (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                setting_key VARCHAR(120) NOT NULL UNIQUE,
                setting_value TEXT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )'
        );

        $defaults = [
            'site_template' => 'modern',
            'support_channel_enabled' => '0',
            'support_channel_label' => 'Telegram Channel',
            'support_channel_url' => '',
        ];

        $stmt = $this->db->prepare('INSERT IGNORE INTO settings (setting_key, setting_value) VALUES (:setting_key, :setting_value)');
        foreach ($defaults as $key => $value) {
            $stmt->execute([
                'setting_key' => $key,
                'setting_value' => $value,
            ]);
        }

        self::$cache = $defaults;
    }
}
