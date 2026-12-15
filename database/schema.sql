CREATE DATABASE IF NOT EXISTS m_landing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE m_landing;

CREATE TABLE IF NOT EXISTS migrations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    migration VARCHAR(190) NOT NULL UNIQUE,
    batch INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(40) NOT NULL DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    slug VARCHAR(140) NOT NULL UNIQUE,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS links (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(160) NOT NULL,
    url VARCHAR(2048) NOT NULL,
    category_id BIGINT UNSIGNED NULL,
    icon VARCHAR(80) NULL,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    status TINYINT(1) NOT NULL DEFAULT 1,
    clicks BIGINT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_links_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS visits (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    visitor_id VARCHAR(64) NOT NULL,
    path VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45) NULL,
    user_agent VARCHAR(500) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_visits_created_at (created_at),
    INDEX idx_visits_visitor_id (visitor_id)
);

CREATE TABLE IF NOT EXISTS settings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(120) NOT NULL UNIQUE,
    setting_value TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT IGNORE INTO users (name, email, password, role) VALUES
('Admin', 'admin@example.com', '$2y$12$/vc6GcCUeY6g.xbl7V/gWOlMHdL8YcUuBr6eB0xCs18YP0Dm4Ve1u', 'admin');

INSERT IGNORE INTO categories (name, slug, sort_order) VALUES
('Productivity', 'productivity', 1),
('Developer Tools', 'developer-tools', 2),
('Design', 'design', 3);

INSERT INTO links (title, url, category_id, icon, is_featured, status)
SELECT 'GitHub', 'https://github.com', 2, 'github', 1, 1
WHERE NOT EXISTS (SELECT 1 FROM links WHERE title = 'GitHub' AND url = 'https://github.com');

INSERT INTO links (title, url, category_id, icon, is_featured, status)
SELECT 'Figma', 'https://figma.com', 3, 'figma', 1, 1
WHERE NOT EXISTS (SELECT 1 FROM links WHERE title = 'Figma' AND url = 'https://figma.com');

INSERT INTO links (title, url, category_id, icon, is_featured, status)
SELECT 'Notion', 'https://notion.so', 1, 'notebook-tabs', 0, 1
WHERE NOT EXISTS (SELECT 1 FROM links WHERE title = 'Notion' AND url = 'https://notion.so');

INSERT IGNORE INTO settings (setting_key, setting_value) VALUES
('site_template', 'modern'),
('support_channel_enabled', '0'),
('support_channel_label', 'Telegram Channel'),
('support_channel_url', '');

INSERT IGNORE INTO migrations (migration, batch) VALUES
('0001_framework_installation', 1);

-- Default admin login:
-- Email: admin@example.com
-- Password: password
