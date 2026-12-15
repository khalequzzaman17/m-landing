# M Landing — Production Deployment Guide

## 1. Server Requirements
- **Web Server**: Apache 2.4+ (with `mod_rewrite`, `mod_headers`, optional `mod_deflate`), LiteSpeed / OpenLiteSpeed, or Nginx.
- **PHP**: PHP 8.1+ (verified on PHP 8.4) with OPcache enabled.
- **Database**: MySQL 8.0+ or MariaDB 10.6+.
- **HTTPS**: Valid TLS certificate (Let's Encrypt / managed SSL).

## 2. Required PHP Extensions
- `pdo_mysql`
- `mbstring`
- `json`
- `openssl`
- `session`
- `ctype`
- `filter`

Verify via CLI: `php -m`

## 3. Database Creation & Least-Privilege User
Create a dedicated database and least-privilege MySQL user (never use `root` in production):

```sql
CREATE DATABASE m_landing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'm_landing_user'@'127.0.0.1' IDENTIFIED BY 'STRONG_RANDOM_PASSWORD';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, INDEX, ALTER ON m_landing.* TO 'm_landing_user'@'127.0.0.1';
FLUSH PRIVILEGES;
```

Import the initial schema:

```bash
mysql -h 127.0.0.1 -u m_landing_user -p m_landing < database/schema.sql
```

## 4. Environment Configuration
Copy `.env.example` to `.env` in the project root (one level above `public/`) and set production values:

```ini
APP_NAME="M Landing"
APP_ENV="production"
APP_KEY="base64:<GENERATE_32_RANDOM_BYTES>"
APP_DEBUG="false"
APP_URL="https://yourdomain.com"

DB_HOST="127.0.0.1"
DB_PORT="3306"
DB_DATABASE="m_landing"
DB_USERNAME="m_landing_user"
DB_PASSWORD="STRONG_RANDOM_PASSWORD"

SESSION_NAME="m_landing_session"
```

Generate a cryptographically secure `APP_KEY`:
```bash
php -r "echo 'base64:' . base64_encode(random_bytes(32)) . PHP_EOL;"
```

## 5. File & Directory Permissions
- Directories: `750` (`chmod 750 app core config database routes storage`)
- PHP/Asset files: `644`
- `.env`: `640` (readable only by owner and web server group)
- `storage/`, `storage/logs/`, `storage/ratelimit/`: `750` and writable by the PHP/web server user.

## 6. DocumentRoot Configuration
### Apache / LiteSpeed / OpenLiteSpeed (Recommended)
Point the virtual host `DocumentRoot` directly to `/path/to/m-landing/public`:

```apache
<VirtualHost *:443>
    ServerName yourdomain.com
    DocumentRoot /var/www/m-landing/public

    <Directory /var/www/m-landing/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### cPanel / Shared Hosting
- Place the application files outside `public_html/` (e.g., `/home/user/m-landing/`) and point the domain's document root to `/home/user/m-landing/public`, **or** symlink `public_html` to `m-landing/public`.
- Never disable `.htaccess` overrides (`AllowOverride All` is required for routing and dotfile/asset rules).
- If `AllowOverride` is disabled on your host, configure equivalent rewrite and deny rules directly in the server vhost.

## 7. HTTPS & Security Headers
- Enable HTTPS at the web server / load balancer and redirect `http://` to `https://`.
- The application automatically sets `Secure` session cookies and `Strict-Transport-Security` (`HSTS`) **only** when `APP_ENV="production"`, `APP_URL` starts with `https://`, and PHP detects HTTPS (`$_SERVER['HTTPS']` or port `443`).
- If behind a reverse proxy (Cloudflare / Nginx), configure `mod_remoteip` or proxy real-IP handling at the web server level so `REMOTE_ADDR` reflects the true client IP (the app intentionally ignores untrusted `X-Forwarded-For` / `X-Forwarded-Proto` headers).

## 8. Initial Administrator Setup
1. Log in at `https://yourdomain.com/login` using the seeded account (`admin@example.com` / `password`).
2. The application enforces an immediate password change on first login when the default password is detected and redirects to `/admin/password`.
3. Choose a strong unique password (minimum 8+ characters, never `'password'`).

## 9. Installer Locking
- If deploying via `/install`, the installer writes `.env` atomically with `APP_ENV="production"`, `APP_DEBUG="false"`, a random `APP_KEY`, creates `storage/installed.lock`, and records `0001_framework_installation` in `migrations`.
- For manual CLI deployments, create the lock marker after importing `database/schema.sql`:
  ```bash
  date -Iseconds > storage/installed.lock
  chmod 640 storage/installed.lock
  ```
- Verify `https://yourdomain.com/install` redirects to `/login`.

## 10. Backup & Recovery
- **Database**: Schedule daily `mysqldump`:
  ```bash
  mysqldump --single-transaction -u m_landing_user -p m_landing | gzip > backup_$(date +%F).sql.gz
  ```
- **Application & `.env`**: Back up `.env` and `storage/installed.lock` in an encrypted vault outside the web root.

## 11. Updating the Application
1. Back up the database and `.env`.
2. Deploy the new release files while preserving `.env` and `storage/installed.lock`.
3. Clear OPcache (`systemctl reload php-fpm` or Apache reload).
4. Static assets automatically bust browser caches via `?v=<filemtime>`.

## 12. Rollback Procedure
1. Restore the previous release directory (keeping `.env` and `storage/installed.lock`).
2. If any schema change was applied, restore the pre-upgrade database dump:
   ```bash
   gunzip < backup_YYYY-MM-DD.sql.gz | mysql -u m_landing_user -p m_landing
   ```
3. Reload PHP-FPM / Apache and verify `/`, `/go/1`, and `/login`.
