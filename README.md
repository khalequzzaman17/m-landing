# M Landing Custom PHP MVC

Pure PHP 8+ MVC application with custom routing, PDO models, CSRF protection, session auth, TailwindCSS UI, and Lucide icons.

## Setup

1. Create the database and import `database/schema.sql`.
2. Update `.env` with your MySQL credentials and `APP_URL`.
3. Point your web server document root to `public`, or visit `http://localhost/m-landing/public` under Laragon.

You can also open `/install` to generate `.env` and import the schema from the browser. Use `.env.example` as the reference format; quoted values such as `APP_NAME="M Landing"` and empty values such as `DB_PASSWORD=""` are supported.

After installation, `/install` is locked. The app records `0001_framework_installation` in the `migrations` table; older installs with populated `users`, `categories`, and `links` tables are detected and marked automatically.

## Default Admin

- Email: `admin@example.com`
- Password: `password`

## Routes

- `/` public landing page
- `/install` browser installer
- `/category/{slug}` category filter
- `/go/{id}` tracked outbound redirect
- `/login` admin login
- `/admin` dashboard
- `/admin/password` change admin password
- `/admin/links` link CRUD
- `/admin/categories` category CRUD
- `/admin/settings` choose the public template

The dashboard includes 14-day visit and unique visitor stats from the `visits` table.

Public links open through a 5-second redirect screen that shows the destination URL before continuing. The support channel button is managed from `/admin/settings` and appears on both public templates when enabled.

## Error Pages And Middleware

- Shared error rendering lives in `app/Views/errors/error.php`.
- Router errors render project pages for 404, 405, missing actions, and missing middleware.
- Middleware aliases are defined in `core/Router.php`; the `auth` alias points to `app/Middleware/AuthMiddleware.php`.

## Security

- CSRF tokens are required for every POST request.
- Output is escaped with `e()` in views; chart JSON uses hex-safe encoding.
- SQL uses PDO prepared statements for user input and allowlists dynamic identifiers.
- Session cookies are HTTP-only, SameSite=Lax, and Secure when served over HTTPS.
- Login attempts are throttled per session.
- Security headers include CSP, X-Frame-Options, X-Content-Type-Options, Referrer-Policy, and Permissions-Policy.
- Tracked outbound redirects only allow valid `http` and `https` URLs.
