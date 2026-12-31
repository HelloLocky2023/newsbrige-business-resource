# Newsbrige Deployment Guide

## 1. Server facts (verified 2026-12-30)

| Item | Value |
|---|---|
| Host | `140.150.227.150`, SSH port 22, user root (password auth, not stored anywhere in the repo) |
| OS | Ubuntu 26.04.1 LTS |
| PHP | 8.3.38 + `php8.3-fpm` (socket `/run/php/php8.3-fpm.sock`) |
| Extensions | `pdo_mysql redis mbstring xml zip gd intl bcmath curl` |
| Composer | 2.11.4 |
| Node / npm | 22.22.2 / 10.9.7 |
| Python | 3.14.4 |
| MySQL | 8.4.13, `127.0.0.1:3306` + `127.0.0.1:33060` only |
| Redis | 8.0.5, `127.0.0.1:6379`, **empty password** |
| Nginx | running, user `www-data` |
| Domain | `newsbrige.com` / `www.newsbrige.com` via Cloudflare (Flexible SSL) |
| Deploy dir | `/opt/newsbrige-business-resource` |
| Git repo | `https://github.com/HelloLocky2023/newsbrige-business-resource` |

MySQL and Redis are shared public infrastructure already used by other
projects (for example the `skillkillers` database). They are never installed,
reconfigured, restarted, flushed or removed for this project.

## 2. First deployment

The server needs a production `.env` that is **not** in Git. Create it from
`.env.example` and set at least:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://newsbrige.com
APP_KEY=base64:...                # php artisan key:generate
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=newsbrige
DB_USERNAME=newsbrige
DB_PASSWORD=<existing account password>
SESSION_DRIVER=redis
CACHE_STORE=redis
CACHE_PREFIX=newsbrige:cache:
REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
REDIS_PREFIX=newsbrige:
QUEUE_CONNECTION=database
AI_ENABLED=false
```

`ADMIN_INITIAL_EMAIL` / `ADMIN_INITIAL_PASSWORD` are optional seed-time values.
If the account `newsbrige@127.0.0.1` exists but the `.env` password does not
match, `deploy.sh` **stops and reports the mismatch** — it never alters an
existing account, as required.

**Admin credentials:** `AdminUserSeeder` never prints the password it generates.
On the first `--install`, `deploy.sh` sets a strong random password and writes it
to `/opt/newsbrige-business-resource/storage/app/admin-credentials.txt`
(`0600`, root-owned, gitignored, never in logs). Read it on the server:

```bash
sudo cat /opt/newsbrige-business-resource/storage/app/admin-credentials.txt
```

Log in at `/admin/login` and change the password at `/admin/password`. To set or
reset it later without exposing the value in a command line or log:

```bash
printf '%s' 'YOUR_NEW_PASSWORD' | php artisan admin:password --email=admin@newsbrige.com
```

Redeployments never overwrite the password of an account that has been used.
Because `optimize_and_permissions` applies a blanket `chown`/`chmod` to
`storage/` on every deploy, it explicitly re-applies `root:root 0600` to the
credentials file afterwards, so the file can never drift to a
web-user-readable mode.

Once you have changed the password at `/admin/password`, delete this file:

```bash
sudo rm -f /opt/newsbrige-business-resource/storage/app/admin-credentials.txt
```

```bash
cd /opt/newsbrige-business-resource
./deploy.sh --install
```

What `--install` does, in order:

1. Read-only infrastructure check (services active, PHP-FPM socket, Redis PING,
   and that MySQL/Redis are bound to loopback only).
2. `git clone` (or reuse an existing clone) and hard-reset to `origin/main`.
3. Validate `.env` keys without printing values; verify the DB account works.
4. `composer install --no-dev --optimize-autoloader`; `npm ci && npm run build`.
5. **Backup** `newsbrige` to `/var/backups/newsbrige/newsbrige_*.sql.gz`.
6. `php artisan migrate --force` and `php artisan db:seed --force`.
7. Clear/rebuild config, route and view caches; invalidate only
   `*newsbrige*site-config*` Redis keys (never `FLUSHDB`).
8. `chown` storage + bootstrap/cache to `www-data`, create `storage:link`.
9. On first install only, provision admin credentials to a root-only file
   (step 8 runs first so its permissions are not altered).
10. Install `deploy/nginx/newsbrige.conf` into sites-available/enabled,
   `nginx -t`, reload Nginx, restart PHP-FPM.
11. HTTP health checks for `/`, `/admin/login`, `/templates`,
    `/tools-resources`, `/case-studies`, `/sitemap.xml`, `/robots.txt`,
    `/about-us`, `/contact`, a 404 path, **and an assertion that `/rss.xml`
    returns 404** (the feed is intentionally hidden; deploy fails if exposed).

Any failure aborts; existing database and Redis data are left untouched. The
pre-migration backup is always taken before step 6.

### Dependency reproducibility

`composer.lock` and `package-lock.json` are committed to the repository and are
the exact versions running in production (77 PHP packages, 167 npm packages,
lockfile v3). `deploy.sh` therefore always runs `composer install` from the lock
file and `npm ci`, so a fresh `--install` on a new machine resolves the same
dependency graph instead of silently upgrading. Update them deliberately:

```bash
composer update --lock          # or composer require <pkg>
npm install <pkg> --save-dev
git add composer.lock package-lock.json && git commit -m "Bump dependencies"
```

Never delete the lock files on the server: without them `composer install`
behaves like an update and `deploy.sh` falls back to `npm install`.

## 3. Subsequent releases

```bash
cd /opt/newsbrige-business-resource
./deploy.sh
```

This pulls the latest commit, rebuilds, backs up, migrates additively, reseeds
idempotently (matched on slug), refreshes caches and reloads services. No data
is deleted. `./deploy.sh --check` performs the read-only checks only;
`--skip-migrate` skips migration + seed.

If the release changes `deploy.sh` itself, `fetch_code()` detects the changed
blob and `main()` re-execs the new script with the same arguments (bash reads a
running script incrementally, so without this the rest of the run would still be
old code). You will see one `deploy.sh was updated by git — restarting with the
new version` line followed by a normal full run.

## 4. Backup and restore

```bash
./scripts/bash/backup.sh
# cron example: 0 3 * * * /opt/newsbrige-business-resource/scripts/bash/backup.sh >> /var/log/newsbrige-backup.log 2>&1
```

Backups are gzip-compressed `mysqldump --single-transaction` output of the
single `newsbrige` database, mode 600, 30-day retention, and only files named
`newsbrige_*.sql.gz` in `/var/backups/newsbrige` are ever deleted.

Restore (destructive — only after an explicit decision):

```bash
gunzip -c /var/backups/newsbrige/newsbrige_YYYYMMDD_HHMMSS.sql.gz \
  | mysql --defaults-extra-file=/root/.newsbrige.cnf newsbrige
```

Never restore into another project's database.

## 5. Nginx / HTTPS

`deploy/nginx/newsbrige.conf` listens on port 80 only; Cloudflare Flexible SSL
terminates HTTPS at the edge. `bootstrap/app.php` calls
`trustProxies(at: '*')` so Laravel honours `X-Forwarded-Proto` and the real
client IP. Nginx passes `HTTP_X_FORWARDED_PROTO` to PHP-FPM. Static assets get
long cache headers, gzip is enabled, dotfiles are denied, and
`sitemap.xml`/`robots.txt` are generated by Laravel. `/rss.xml` is explicitly
rejected with a 404 and `Cache-Control: no-store` at the Nginx layer, so the
feed cannot be served from an application or edge cache.

## 6. Operations commands

```bash
php artisan route:list
php artisan migrate:status
php artisan about
systemctl status php8.3-fpm nginx mysql redis-server
ss -lnt | grep -E ':(80|3306|6379|33060)\b'
tail -f storage/logs/laravel.log
nginx -t && systemctl reload nginx
```

Queue: `QUEUE_CONNECTION=database`; a worker is only needed if queued jobs are
introduced (`php artisan queue:work` under a supervisor). No queue worker is
required for the first release.

## 7. Rollback

```bash
cd /opt/newsbrige-business-resource
git reset --hard <previous-commit>
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan config:clear && php artisan route:clear && php artisan view:clear
systemctl restart php8.3-fpm && systemctl reload nginx
```

Migrations are additive; if a release added a column that the previous code
does not use, Laravel simply ignores it — no destructive down migration is run
automatically.

## 8. Safety invariants

- No `apt install`, `systemctl restart mysql`, `redis-cli CONFIG SET`, or
  `FLUSHALL` / `FLUSHDB` / `artisan cache:clear` anywhere in the deploy path.
- No `DROP DATABASE`, `DROP TABLE` or `migrate:fresh`.
- No credential in Git, logs, command lines or deploy output.
- `.env` is gitignored; `.env.example` has placeholders only.
