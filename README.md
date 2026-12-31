# Newsbrige — Global Entrepreneurship & Business Operations Resource Platform

**Practical Resources to Start, Run and Grow Your Business.**

Newsbrige is an English-language resource platform for founders, owner-operators
and small teams: in-depth business guides, genuinely usable downloadable
templates, grounded tool reviews and evidence-based case studies.

- Production site: <https://newsbrige.com>
- Repository: <https://github.com/HelloLocky2023/newsbrige-business-resource>
- Deploy directory: `/opt/newsbrige-business-resource`
- Admin: `/admin` (login at `/admin/login`)

## Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.3, Laravel 12 (monolith), Blade, Eloquent |
| Database | MySQL 8.x, Laravel Migrations + Seeders |
| Cache / Session | Redis (project prefix `newsbrige:`) |
| API | RESTful `/api/v1/*`, published content only |
| Front end | HTML5, CSS3, vanilla JS, Tailwind CSS 4 via Vite, Node.js 22 |
| Web server | Nginx + PHP-FPM 8.3; HTTPS terminated by Cloudflare (Flexible) |
| Helpers | Python 3 (content/SEO checks, template generation, data tasks) |

MySQL and Redis are **shared server infrastructure**. This project owns only the
`newsbrige` database, the `newsbrige` DB account, its `newsbrige:` Redis key
prefix and its own files. Nothing in this repository installs, reconfigures,
restarts, flushes or removes those services.

## Quick start (local development)

Requirements: PHP 8.3+ with `pdo_mysql`, `redis`, `mbstring`, `xml`, `zip`,
`gd`, `intl`, `bcmath`; Composer 2; Node 22; MySQL; Redis.

```bash
cp .env.example .env
# edit .env: DB_*, REDIS_*, APP_URL
composer install
npm install && npm run dev       # or npm run build for production assets
php artisan key:generate
php artisan migrate
php artisan db:seed             # admin, categories, config, releases, content
php artisan serve
```

`.env` is gitignored. `.env.example` contains placeholders only.

### Front-end build

`resources/css/app.css` and `resources/js/app.js` are the Vite entry points
(`vite.config.js`). `npm run build` writes versioned assets to `public/build/`
with a manifest consumed by `@vite`. `public/build/` is gitignored and rebuilt
by `deploy.sh` on every deployment.

### Python helpers

```bash
python3 -m venv .venv
.venv/bin/pip install -r scripts/python/requirements.txt
.venv/bin/python scripts/python/generate_templates.py      # regenerate the 7 template files
python3 scripts/python/check_content.py --json reports/content-check.json
```

`check_content.py` validates frontmatter fields, category slugs against
`CategorySeeder`, semantic slugs, SEO title/description lengths, word counts,
heading structure, duplicate titles/openings, AI clichés, unsupported-claim
hints and the existence of every manifest template file. It exits non-zero on
errors and supports `--strict` for CI. `generate_templates.py` needs the
packages in `requirements.txt` (`python-docx`, `openpyxl`, `reportlab`); the
content checker needs only the standard library.

## Content library

| Section | Count | Location |
|---|---:|---|
| Start / Run / Grow guides | 9 | `content/articles/*.md` |
| Case studies | 3 | `content/case-studies/*.md` |
| Tool reviews | 3 | `content/tools/*.md` |
| Template introductions | 7 | `content/templates/*.md` |
| Real downloadable template files | 7 | `storage/app/public/templates/` |

All content is authored in Markdown with frontmatter, converted to safe HTML
(`html_input=strip`, `allow_unsafe_links=false`) and loaded idempotently by
`ContentSeeder` matched on slug. Template files are original DOCX, XLSX, PDF
and CSV documents registered in `content/templates/manifest.json`.

## Admin initialisation

`AdminUserSeeder` creates one administrator **only if no admin user exists** —
it never resets or overwrites an existing password. Its random password is
never printed or stored; the deployment script finishes the provisioning:

- On the first `--install`, `deploy.sh` sets a strong random password and writes
  it to `storage/app/admin-credentials.txt` (mode `0600`, root-owned, gitignored,
  never logged). Read it on the server with:
  `sudo cat /opt/newsbrige-business-resource/storage/app/admin-credentials.txt`
- An admin account that has already been used (has a `last_login_at`) is never
  touched by redeployments.
- To set or reset a password explicitly, without exposing the value on the
  command line or in logs:

  ```bash
  printf '%s' 'YOUR_NEW_PASSWORD' | php artisan admin:password --email=admin@newsbrige.com
  # or, on an interactive terminal (hidden prompt):
  php artisan admin:password
  ```

- Optional seed-time values: `ADMIN_INITIAL_EMAIL`, `ADMIN_INITIAL_PASSWORD`
  (≥12 chars). When set, put the same value in your password manager and remove
  it from `.env` after the first login.

Passwords are stored with `Hash::make`; login is rate-limited
(`throttle:6,1`); the `admin` guard uses its own session provider; password
changes require `min:12` + confirmation. All admin write operations are
recorded in `admin_operation_log`. Change the initial password at
`/admin/password` after first login.

## Deployment

See [`docs/DEPLOYMENT.md`](docs/DEPLOYMENT.md). In short:

```bash
# first time on the server
./deploy.sh --install
# every later release
./deploy.sh
```

`deploy.sh` checks shared infrastructure read-only, pulls from Git, verifies
`.env` and the existing DB account (and **stops** on a password mismatch
rather than altering the account), installs dependencies, builds assets,
backs up `newsbrige` before migrating, runs `migrate --force` and `db:seed`,
sets permissions, installs the Nginx site, restarts PHP-FPM, reloads Nginx and
runs HTTP health checks. It never drops a database, never runs `FLUSHALL`/
`FLUSHDB` and never prints a credential.

Nginx config: `deploy/nginx/newsbrige.conf`. Scheduled backup:
`scripts/bash/backup.sh` (project database only, 30-day retention).

## Documentation

| Document | Contents |
|---|---|
| `docs/DEPLOYMENT.md` | Server layout, first deploy, updates, backups, rollback, ops commands |
| `docs/SEO.md` | SEO implementation, GA4/GSC reserved settings, redirects |
| `docs/AI.md` | Server-side AI assist, gateway format, safety limits |
| `docs/CONTENT.md` | Content inventory, counts, template manifest |
| `docs/TESTING.md` | Functional test report (live production verification) |
| `docs/FINAL_REPORT.md` | Delivery status, environment, counts, update/deploy procedure |
| `docs/DATABASE.md` | Table design and relationships |

## License / copyright

© Newsbrige. All rights reserved. Templates in this repository are original
works created for Newsbrige; they are provided as working aids, not legal, tax
or accounting advice.
