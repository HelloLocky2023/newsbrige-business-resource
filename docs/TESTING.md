# Newsbrige v1.0.0 — Functional Test Report

Executed against the production deployment on `140.150.227.150`
(`/opt/newsbrige-business-resource`), with `Host: newsbrige.com` on the local
Nginx listener and over the public `https://newsbrige.com` origin (Cloudflare
Flexible). All checks below were run on the live server, not against mocks.

## 1. Environment and deployment

| Check | Result |
|---|---|
| OS / PHP | Ubuntu 26.04.1 LTS, PHP 8.3.38 with php-fpm8.3 |
| MySQL | 8.4.13, `127.0.0.1:3306` / `33060` only, service reused unchanged |
| Redis | 8.0.5, `127.0.0.1:6379` only, empty password, `PONG` |
| Nginx | site `newsbrige.conf` installed, `nginx -t` OK, PHP-FPM restarted |
| Composer / Node | 2.11.4 / v22.22.2; `composer install --no-dev`, `npm ci`, `npm run build` |
| Vite output | `public/build/manifest.json` present |
| Laravel caches | `config`, `route`, `view` cached successfully |
| `deploy.sh --install` | **DEPLOY SUCCESS**, exit code 0, no warnings other than an intentional "credentials already present" notice |
| Pre-migration backup | `/var/backups/newsbrige/newsbrige_*.sql.gz` written before each migrate (100 KB) |
| Log hygiene | No password, API key or credential in deploy output; no temp client-config files left behind |

## 2. Front-end HTTP matrix

`Host: newsbrige.com` via `http://127.0.0.1` (Nginx), plus public HTTPS checks.

| Path | Expected | Result |
|---|---|---|
| `/` | 200 | 200 |
| `/start-a-business`, `/run-a-business`, `/grow-a-business` | 200 | 200 |
| `/templates` | 200 | 200 |
| `/templates/business-plan-template` | 200 | 200 |
| `/tools-resources` | 200 | 200 |
| `/case-studies` | 200 | 200 |
| `/search?q=cash+flow` | 200 | 200 |
| `/search?q=zzqqxy123` | 200 + no-results message | 200 ("No results", "Try a…") |
| `/about-us`, `/contact`, `/privacy`, `/terms`, `/disclaimer`, `/copyright` | 200 | 200 |
| `/sitemap.xml`, `/robots.txt` | 200 | 200 |
| `/rss.xml` (feed hidden by request) | 404 | 404 (no `Cache-Control` storage) |
| `/articles/build-a-content-marketing-engine` | 200 | 200 |
| `/nonexistent-page` | 404 | 404 (custom error view) |

Public `https://newsbrige.com`: home 200 with the correct
`<title>Newsbrige | Practical Resources to Start, Run and Grow Your Business`,
`/admin/login` 200, and a real template download 200 with the correct
`application/vnd.openxmlformats-officedocument.wordprocessingml.document`
content type. DNS resolves to Cloudflare; HTTPS terminates there (Flexible).

## 3. Database-driven content

Counts read from MySQL via Eloquent after seeding:

| Entity | Count |
|---|---:|
| `article` (all `PUBLISHED`) | 12 |
| `template` | 7 |
| `template_file` | 7 |
| `resource` (tools) | 3 |
| `resource_category` | 34 |
| `admin_user` | 1 |
| `site_release` | 5 |
| `site_config` | 13 |

`ContentSeeder` reported `{"article":9,"case_study":3,"template":7,"tool":3,"file":7}` —
the 12 `article` rows are 9 guides + 3 case studies; tools are stored as
`resource` rows. 22 long-form English pieces total, 7 real template files.
The home page shows live counts (published guides, downloadable templates) and
DB-backed cards; the article detail page rendered 2,652 words of HTML with H1,
Table of Contents, FAQ and 4 JSON-LD blocks.

## 4. Template downloads (real files)

All seven downloads returned 200; the first was byte-verified:

| Slug / file id | Code | File | Size |
|---|---|---|---:|
| `business-plan-template/1` | 200 | DOCX | 38,036 B |
| `startup-budget-template/2` | 200 | XLSX | 6,188 B |
| `cash-flow-forecast-template/3` | 200 | XLSX | 6,645 B |
| `marketing-plan-template/4` | 200 | DOCX | 37,970 B |
| `weekly-business-planner/5` | 200 | PDF | 3,379 B |
| `business-operations-checklist/6` | 200 | CSV | 1,028 B |
| `employee-onboarding-checklist/7` | 200 | CSV | 977 B |

`Content-Disposition: attachment; filename="Business Plan Template.docx"`,
`Content-Length: 38036`, downloaded bytes 38,036 (match), and
`download_count` increments in `template_file` / `template`. DB `file_size`
values were re-synced with the real files. Files are original Newsbrige
documents created by `scripts/python/generate_templates.py`.

## 5. Forms, API and AI assist

| Test | Result |
|---|---|
| Contact form CSRF token | 40-char token parsed from `/contact` |
| `POST /contact` with valid fields | 302, `contact_message` row created (status `UNREAD`) |
| `POST /newsletter` | 302, `newsletter_subscriber` row created (`ACTIVE`) |
| Spam guards | honeypot `website` max:0, `throttle:5,1`, link-count and duplicate checks in code |
| `/api/v1/articles` | 200 JSON paginator, `data` has 9 `PUBLISHED` items |
| `/api/v1/categories`, `/templates`, `/tools`, `/search?q=budget` | 200 |
| `AIService` | `enabled=yes`; a real server-side call returned `AI_OK` through the native `/services/aigc/text-generation/generation` gateway, key only in `.env` |

AI results are suggestions in `/admin/ai`; nothing is auto-published and a
gateway failure returns `null` without breaking page requests.

## 6. Admin

| Test | Result |
|---|---|
| `GET /admin/login` | 200 |
| `POST /admin/login` with provisioned credentials | 302 (successful auth) |
| `/admin` dashboard | 200, shows Dashboard / Published / Unread counts |
| `/admin/articles`, `/templates`, `/resources`, `/categories`, `/messages` | 200 each |
| `/admin/configs`, `/releases`, `/subscribers`, `/logs`, `/ai`, `/password` | 200 each |
| Unauthenticated admin routes | redirected to `/admin/login` by `admin.auth` |

Admin password is `Hash::make`-stored, rate-limited (`throttle:6,1`), and the
initial password is written only to a root-only `0600` file on the server
(`storage/app/admin-credentials.txt`), never to Git or logs. `admin:password`
sets or resets it from stdin/hidden prompt.

## 7. SEO verification

| Item | Result |
|---|---|
| Canonical | `<link rel="canonical" href="https://newsbrige.com">` (forced https behind Cloudflare) |
| Open Graph / Twitter Card | 6 OG tags, 3 Twitter tags on home |
| JSON-LD | 2 blocks on home, 4 on an article (Organization, WebSite, Article, BreadcrumbList, FAQPage where applicable) |
| XML Sitemap | 69 `<loc>` entries, all `https://newsbrige.com/...` |
| Robots.txt | Laravel-generated: `User-agent: *`, `Allow: /`, `Disallow: /admin`, `/storage/`, `/vendor/`, `Sitemap: https://newsbrige.com/sitemap.xml` |
| RSS | deliberately hidden: `/rss.xml` 404, no `application/rss+xml` discovery tag, no footer link, no copy mentioning a feed |
| Breadcrumbs | present on article, category, tool, template, case-study and static pages |
| Image ALT / lazy loading | original SVG illustration on home with descriptive `alt`, `loading="lazy"`, `decoding="async"`; SVG favicon |
| Internal links | 81 absolute internal links on home, plus related-resource blocks on detail pages |
| 301 mechanism | `site_redirect` table + `HandleRedirects` middleware registered for the `web` group |
| GA4 / GSC | placeholders only in `.env.example` / `x-seo`; not claimed as connected |
| Mobile / performance | responsive CSS with breakpoints, Vite-built versioned assets cached 1y, gzip on, static assets cached 30d |

## 8. Infrastructure safety

- `ss -lnt` confirms MySQL/Redis on loopback only; `deploy.sh` refuses to run
  if they appear exposed.
- No `FLUSHALL` / `FLUSHDB` / `artisan cache:clear` anywhere; cache invalidation
  only deletes keys matching `*newsbrige*site-config*`. Observed Redis keys use
  the `newsbrige:` prefix; `dbsize` includes other projects' keys and they were
  untouched.
- Existing `newsbrige` database, `newsbrige@127.0.0.1` account and its
  `newsbrige.*` grants were reused unchanged; the deploy stops on a password
  mismatch instead of altering the account.
- `AdminUserSeeder` is idempotent and never overwrites an existing admin
  password; `deploy.sh` only provisions a password for a never-used account.
- No `laravel.log` errors/exceptions after the test run.

## 9. Defects found and fixed during this deployment

1. `AppServiceProvider::boot()` queried `site_config` before the first migration,
   locking artisan → made settings lazy + fault-tolerant.
2. Admin route names collided with front-end names under `route:cache` →
   namespaced all admin routes with `admin.`.
3. `deploy.sh` EXIT trap / `mysql_cnf` command-subscription subshell left
   `TMPFILES` empty: false exit code 1 and leaked credential temp files →
   caller now registers the path and trap returns 0.
4. `deploy.sh` Redis key loop aborted under `set -e` on empty lines → guarded.
5. `AdminUserSeeder` generated an unrecoverable random password → added
   `admin:password` and root-only credential file provisioning (timezone-safe
   `last_login_at` check, explicit project DB with `-D`).
6. Template files were excluded by Laravel's `storage/app/public/.gitignore`
   and never reached the server → whitelisted `templates/`, re-seeded file sizes.
7. Generated URLs were `http://` behind Cloudflare Flexible → forced https in
   production.
8. Laravel's `public/robots.txt` skeleton shadowed the generated one → removed.

## 10. Outstanding notes (not defects)

- Cloudflare DNS/SSL mode and any GA4 / Search Console verification are
  account-side settings; the site serves the correct content over HTTPS today.
- The first admin login should be followed by a password change at
  `/admin/password`; the credentials file can then be removed from the server.
- AI assist is enabled for editorial suggestions only; no AI content is
  auto-published.

## 11. Post-delivery redeployment verification (2026-12-31)

A full `./deploy.sh` (update mode) was rerun on the production server to close
out the earlier run whose output was truncated by a proxy 502. Exit code 0,
`DEPLOY SUCCESS` printed. Verified idempotency end to end:

| Check | Result |
|---|---|
| Working tree | `b80d3c2`, unchanged after pull |
| Shared infrastructure | read-only check passed; MySQL/Redis still loopback-only |
| Composer | `Nothing to install, update or remove` from the lock file |
| Front-end build | Vite build succeeded, `public/build/manifest.json` present |
| Pre-migration backup | `newsbrige_20261230_205617.sql.gz` (100K, mode 600) |
| Migrations | `Nothing to migrate` (6 migrations all `Ran`) |
| Seeders | all 5 `DONE`, content re-seeded by slug, no duplicates |
| Redis invalidation | only `*newsbrige*site-config*` keys touched |
| Nginx / PHP-FPM | config unchanged, reload/restart successful |
| HTTP health checks | 11 routes 200, unknown path 404 |

Independent server-side health check after the deploy: `php8.3-fpm`, `nginx`,
`mysql`, `redis-server` all active; `nginx -t` successful; `ss -lnt` shows
3306/33060/6379 bound to loopback only; Laravel 12.78.0; all 12 local HTTP
probes 200; no errors/exceptions in `laravel.log`; 6 timestamped backups
retained. Database counts unchanged: 12 article, 7 template, 7 template_file,
3 resource, 34 resource_category, 5 site_release, 13 site_config,
1 admin_user, 1 contact_message, 1 newsletter_subscriber.

Public re-check over `https://newsbrige.com`: 11 routes 200, unknown path 404,
`robots.txt` contains `Sitemap: https://newsbrige.com/sitemap.xml`, and the home
canonical is `https://newsbrige.com` (no `http://` leakage).

**Fix applied in this pass:** `composer.lock` and `package-lock.json` were
generated on the server but never committed, so a fresh `--install` would have
resolved different dependency versions. Both are now version-controlled at the
production-tested versions; see `docs/DEPLOYMENT.md` §2 "Dependency
reproducibility".

## 12. RSS feed hidden (2026-12-31)

At the owner's request the RSS feed was removed from the public surface. The
`/rss.xml` route, `SeoController::rss()`, the `seo.rss` view, the
`<link rel="alternate" type="application/rss+xml">` discovery tag and the
footer "RSS Feed" link were all removed; the About page copy no longer mentions
a feed, and `deploy/nginx/newsbrige.conf` rejects `/rss.xml` with 404 +
`Cache-Control: no-store`. `robots.txt` intentionally has **no** `Disallow`
line for it (that would advertise the path). `deploy.sh` now asserts the 404
during health checks, so a regression fails the deploy.

Verified on the server and over `https://newsbrige.com`: `/rss.xml` 404
(`cf-cache-status: DYNAMIC`, no stale edge cache), home / sitemap / robots /
admin-login still 200, zero `application/rss+xml` or "RSS Feed" strings in the
home HTML, no rss entry in the sitemap or robots.txt. Admin release notes were
synced: `v1.0.3` renamed "SEO foundations" without RSS, new `v1.0.5`
"Feed visibility" (6 notes total). The tables above describing the earlier
release are historical; the current expectation for `/rss.xml` is 404.
