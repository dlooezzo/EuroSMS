# GearSMS production deployment

## Requirements

- PHP 8.2 or newer.
- Required extensions: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML.
- PDO MySQL or PDO SQLite.
- Apache with `mod_rewrite`, Nginx, or another Laravel-compatible web server.
- MySQL 8 or MariaDB 10.6+ recommended for production.

## Secure directory layout

Preferred Apache/cPanel layout:

1. Upload Laravel application files outside `public_html`, for example `/home/user/gearsms`.
2. Set `public_html` to the package `public` directory contents.
3. Update `public_html/index.php` paths to point to the application directory.
4. Keep `.env`, `vendor`, `storage`, `bootstrap`, `config`, `database`, `tests`, `resources`, and `routes` outside the document root.

Fallback layout: extract the package at the document root only when hosting forces it. Set directory permissions and protect all sensitive files with server rules. This layout is less secure.

## Environment

Copy `.env.production.example` to `.env` and configure:

- `APP_URL`
- `APP_ENV=production`
- `APP_DEBUG=false`
- Database credentials
- Mail credentials
- Session and cache drivers

Generate `APP_KEY` with SSH: `php artisan key:generate --force`.

Without SSH, use a hosting PHP environment or secure control-panel command. Never paste a real key into public documentation or source control.

## Database

Back up the database first. Then run:

```sh
php artisan migrate --force
```

Never run `migrate:fresh` in production.

## First administrator

SSH:

```sh
php artisan app:create-admin --email=admin@example.com --password='CHANGE-ME'
```

Use a password of at least 12 characters. Without SSH, use a hosting control-panel terminal or a one-time host-supported secure command. Do not expose a public administrator endpoint.

## Permissions

Writable by the web server:

- `storage`
- `bootstrap/cache`

Use owner/group ownership and `775` where supported. Avoid `777`. If the host cannot change ownership, use its documented minimum writable permissions.

## Scheduler

Standard shared-hosting cron:

```cron
* * * * * php /absolute/path/to/artisan schedule:run >> /dev/null 2>&1
```

cPanel: add this command in Cron Jobs with the PHP path reported by the host. Standard shared hosting normally runs minute-level tasks. Exact 5–20 second execution requires sub-minute scheduler support or a continuously running worker.

## Backups

Create and download backups only from the protected control panel. Restoration requires the exact `RESTORE` confirmation and creates a pre-restore backup. SQLite restoration replaces the active database through a temporary validated database file. MySQL restoration uses a controlled SQL import and cannot promise full transactional rollback.

If `mysqldump` is unavailable, the service uses a PHP fallback for SQLite. MySQL hosts should provide `mysqldump` and `mysql` for reliable backup and restore.

## HTTPS and security

Enable HTTPS at the host or CDN. Set `APP_URL` to HTTPS and enable secure cookies. Protect `/control-panel` with authentication and TLS.

## Troubleshooting

- 403: permissions, document-root, or authorization.
- 404: Apache rewrite rules, document-root, or missing route.
- 419: expired CSRF session or incorrect `APP_URL`.
- 500: inspect `storage/logs/laravel.log`; verify `.env`, permissions, and PHP extensions.

## Update and rollback

Take a database backup before updating. Upload a new package, preserve `.env`, run migrations, clear caches, and verify public/admin routes. Roll back application files and restore the database backup only if the update fails.
