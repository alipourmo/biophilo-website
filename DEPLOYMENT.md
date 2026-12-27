# Biophilo deployment notes

## Recommended cPanel layout

```text
public_html/                 <- document root points here (public/ contents)
  index.php
  setup.php
  assets/
  uploads/
  .htaccess

private_app/                 <- keep outside public_html
  app/ config/ core/ resources/ routes/ database/ storage/
```

If the hosting provider requires the entire extracted package under `public_html`, the included `.htaccess` files deny the private directories. The safest arrangement is still a dedicated `public/` document root.

## Database import

Use phpMyAdmin’s SQL import tab, not the database’s table editor:

1. `database/schema.sql`
2. `database/seed.sql`

The schema uses InnoDB, foreign keys, indexes, and `utf8mb4`. The seed is for a fresh installation and uses fixed demo IDs. Back up the database before importing again.

## Apache / LiteSpeed

`public/.htaccess` sends non-file requests to `index.php` and sets basic security headers. `public/uploads/.htaccess` blocks executable extensions and PHP execution where supported. If a host disallows an `Options` or `php_flag` directive, remove only that directive and retain the rewrite and `FilesMatch` rules; do not expose uploads as a script-execution directory.

For Nginx, reproduce the front-controller rule and deny access to private directories. Nginx does not read `.htaccess`:

```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
location ~* /(app|config|core|database|resources|routes|storage)/ {
    deny all;
}
```

Set `fastcgi_param SCRIPT_NAME /index.php` according to your PHP-Fpm configuration and point the document root at `public/`.

## Setup lock and administrator recovery

- `public/setup.php` works only while `administrators` is empty and `storage/setup.lock` is absent. A short-lived `storage/setup-race.lock` mutex serializes first-time administrator creation; it is runtime-only and is excluded from the deployment archive.
- After first login succeeds, keep the lock file. Removing `public/setup.php` is also safe.
- If recovery is needed, use the hosting provider’s secure database/admin procedure. Do not put credentials in chat, source control, or public files.
- To intentionally re-run first-time setup on a new empty database, remove the old lock only after confirming the new database has no administrator.

## Backups and upgrades

- Export the MySQL database regularly with phpMyAdmin or the host backup tool.
- Back up `public/uploads/` and the private `config/*.local.php` files securely.
- Upload new code without overwriting local configuration or uploaded media.
- Apply schema changes as a reviewed migration; do not re-import the demo seed over edited content.
- Test PHP error logs after deployment. Public responses intentionally omit stack traces and credentials.

## Common issues

| Symptom | Check |
|---|---|
| 500 connection error | `config/database.local.php`, DB user privileges, PDO MySQL extension |
| Setup says schema is missing | Import `database/schema.sql` first |
| Clean URLs return 404 | Document root is `public/`, mod_rewrite is enabled, `.htaccess` is present |
| Upload fails | `public/uploads/` write permission, PHP upload limits, image MIME/extension |
| `Class "Brand" not found` after the branding update | Upload `core/Brand.php` and `core/Bootstrap.php` together with all new brand components/assets; deploying only the modified layouts is incomplete |
| Setup remains available | An administrator already exists or `storage/setup.lock` is present; inspect both securely |
| Canonical/sitemap domain is wrong | Set `APP_URL` or `url` in `config/app.local.php` |

## Archive

Run `bash scripts/build_zip.sh` to create the upload package. The archive intentionally excludes local credentials, runtime SQLite files, setup locks, logs, and user uploads.
