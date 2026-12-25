# Biophilo

Biophilo is a Persian-first, RTL Life Sciences platform built with **PHP 8.2+ and MySQL 8.0+**. It is a real database-backed application, not a static mockup and not a Node.js production architecture.

## Included

- Responsive dark editorial UI with local Vazirmatn fonts and original SVG scientific artwork
- Journal, article details, Academy, courses, workshops/webinars, learning paths, Resources, Community, scientific taxonomy, and unified search
- Normalized MySQL schema with shared scientific categories and tags
- Real Persian demo content; community profiles and instructor names are explicitly marked as samples
- Password-protected admin dashboard with real counts, content CRUD, publish/unpublish, drafts, previews, categories, tags, media, and site settings
- Secure administrator setup with `password_hash()`, `password_verify()`, session regeneration, CSRF protection, secure cookies, and login throttling
- Browser-only bookmarks/favorites and demo course enrollment using `localStorage`
- Contact messages, canonical metadata, Open Graph, JSON-LD where appropriate, sitemap, robots, and error pages
- Optional SQLite driver for local smoke tests only; **production should use MySQL**

## Requirements

### Production / shared hosting

- PHP 8.2 or newer (PHP 8.3 recommended)
- PDO MySQL support
- MySQL 8.0+
- Apache or LiteSpeed with `.htaccess` support
- No Composer, SSH, Node.js, or mandatory background service is required
- Writable `storage/` and `public/uploads/` directories

### Local smoke test (optional)

PHP with PDO SQLite is enough for the optional development driver. This does not replace the MySQL installation path.

## Run locally in Docker (development)

The repository includes a Docker Compose stack for local development:

- PHP 8.3 with PDO MySQL, served by PHP's built-in development server
- MySQL 8.0, initialized from `database/schema.sql` and `database/seed.sql`
- The project directory bind-mounted, so edits appear on the next page refresh
- `APP_DEBUG=true` and an explicit development PHP configuration

Prerequisite: Docker Desktop or Docker Engine with Docker Compose v2.

```bash
docker compose up -d --build
```

The first start seeds MySQL and can take a little while. Then open:

- Site: http://localhost:8001
- First-time administrator setup: http://localhost:8001/setup.php
- Admin: http://localhost:8001/admin

Create the first administrator through `setup.php` (username, display name, and a password of at least 12 characters). No administrator is included with the demo seed.

Useful commands:

```bash
docker compose ps
docker compose logs -f app
docker compose down
```

To reset the local database and rerun the seed, stop the stack with `docker compose down -v`, remove `storage/setup.lock`, and start it again with `docker compose up -d --build`. The seed files run only when the `db_data` volume is created for the first time. The MySQL port is not exposed on the host; use `docker compose exec db mysql -ubiophilo -pbiophilo_dev_password biophilo` for direct database access. The credentials and bind-mounted server are intended for local development only.

## Directory map

```text
app/                 Controllers and the shared Content repository
config/              Private app/database configuration (never public)
core/                Bootstrap, PDO database, routing, auth, views, security
database/            MySQL + optional SQLite schemas, seed data, SQLite initializer
public/              Document root: front controller, setup, assets, uploads
resources/views/     Reusable RTL layouts, components, public and admin views
routes/web.php       Clean URL route map
storage/             Private logs/cache and setup lock
scripts/             Deployment archive helper
```

## cPanel installation

1. **Upload the application.** Extract `biophilo-deploy.zip`. Set the hosting document root to the `public/` directory. If your host only allows the account root as document root, upload the contents of `public/` to that root and keep `app/`, `config/`, `core/`, `resources/`, `routes/`, `database/`, and `storage/` outside the public root. The supplied root `.htaccess` also denies direct access to private directories when applicable.
2. **Create a database.** In cPanel → MySQL Databases, create a database and user. Use `utf8mb4` / `utf8mb4_unicode_ci`.
3. **Configure private credentials.** Copy `config/database.local.php.example` to `config/database.local.php` and fill in the host, database, username, and password supplied by the host. Copy `config/app.local.php.example` to `config/app.local.php` and set `url` to the public HTTPS origin or application root (including a subdirectory). These files are outside `public/` and are gitignored. Environment variables (`DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `APP_URL`) also work.
4. **Import the schema.** In phpMyAdmin, select the new database and import `database/schema.sql`.
5. **Import initial content.** Import `database/seed.sql` into the same fresh database. Do not import the seed twice; explicit demo IDs are intentional.
6. **Set permissions.** Make `storage/` and `public/uploads/` writable by PHP. Keep `storage/` and `config/` inaccessible through the web where possible; the included Apache rules provide an additional layer.
7. **Create the administrator.** Open `https://your-domain/setup.php`. Choose a unique Latin username and a password of at least 12 characters. The script creates the first administrator with `password_hash()` and writes `storage/setup.lock`. After that, setup is disabled. You may remove `public/setup.php` after confirming login; do not remove the lock before verifying that an administrator exists.
8. **Sign in.** Open `/admin` or `/admin/login`. The dashboard counts are queried from the actual records.

See [DEPLOYMENT.md](DEPLOYMENT.md) for Nginx notes, backups, upgrades, and troubleshooting.

## Optional SQLite smoke test

From the project root, with PHP CLI available:

```bash
php database/init-sqlite.php /absolute/path/storage/biophilo.sqlite
DB_DRIVER=sqlite \
DB_SQLITE_PATH=/absolute/path/storage/biophilo.sqlite \
php -S 0.0.0.0:8000 -t public
```

Then open `http://localhost:8000/setup.php`, create an administrator, and visit `/admin`. SQLite is intentionally not the documented production database.

## Demo interactions and boundaries

- **Bookmarks/favorites:** stored under `biophilo_favorites` in browser `localStorage`; no account or cloud sync is claimed.
- **Demo enrollment:** stored under `biophilo_demo_enrollments` in browser `localStorage`; no seat, payment, certificate, or server-side enrollment is created.
- **Contact form:** validates and stores a message in `contact_messages`; it does not promise an automatic email response.
- **Community:** the initial profiles are fictional samples. Replace them with verified information before presenting them as real people.
- **Analytics:** no view counters or fabricated analytics are shown. Dashboard numbers are real database counts.

## Security and maintenance

- All request-driven SQL values use prepared PDO statements; table/column names come from fixed allowlists.
- Public output is escaped. Rich article HTML is passed through an allowlist sanitizer before rendering and again before display.
- Uploads are limited to validated JPEG/PNG/WebP/GIF images, randomized filenames, size limits, and an Apache execution block.
- CSRF tokens protect state-changing forms. Login throttling is stored in `login_attempts`.
- Keep `APP_DEBUG=false` in production. Error details go to server logs, not public responses.
- Back up both the MySQL database and `public/uploads/`; keep `config/*.local.php` and `storage/setup.lock` private.

## Build the deployable ZIP

```bash
bash scripts/build_zip.sh
```

The script creates `biophilo-deploy.zip` in the project root while excluding Git metadata, local credentials, SQLite databases, setup locks/mutex files, logs, and uploaded user files.
