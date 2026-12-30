# Newsbrige Database Design

MySQL 8.x, `utf8mb4`, `BIGINT UNSIGNED` auto-increment primary keys,
`created_at` / `updated_at` timestamps, indexes on slug/status/category/date,
soft deletes on content tables. The authoritative schema is the Laravel
migrations in `database/migrations/`; `database/sql/schema.sql` is a generated
structure snapshot for review.

## Tables (21)

| Table | Purpose |
|---|---|
| `admin_user` | Admin accounts (`Hash::make` password, ACTIVE/DISABLED status) |
| `resource_category` | Navigation modules, sub-categories, type, module, sort order |
| `article` | Guides and case studies (`content_type`, `module`, status, SEO fields) |
| `template` | Template pages with summary, SEO fields, featured flag, download count |
| `template_file` | Downloadable DOCX/XLSX/PDF/CSV files with size + download count |
| `resource` | Tool reviews: positioning, features, users, pros, limits, pricing, official URL, last verified |
| `resource_tag` / `resource_tag_relation` | Extensible tagging |
| `article_resource_relation` | Article ↔ tool internal linking |
| `resource_click` | Per-day click aggregation for tools |
| `contact_message` | Contact form submissions with status UNREAD/READ/REPLIED/CLOSED |
| `newsletter_subscriber` | Newsletter signups (stored in MySQL, no email sending in v1) |
| `site_config` | Brand, slogan, SEO defaults, social links, contact email, GA4/GSC reserved fields |
| `admin_operation_log` | Admin write-operation audit |
| `site_release` | Version/update records (Dashboard shows the latest 5) |
| `site_redirect` | 301/302 redirect rules used by `HandleRedirects` middleware |
| `migrations` / `cache` / `jobs` / `sessions` | Laravel framework tables |

## Content field contract

`article`, `resource`, `template` each carry `title`, `slug` (unique),
`summary`, `content`, `category_id`, `status` (DRAFT/PUBLISHED/ARCHIVED),
`seo_title`, `seo_description`, `published_at`, timestamps.

## Seeders (`database/seeders/`)

| Seeder | Behaviour |
|---|---|
| `AdminUserSeeder` | Creates one admin **only when the table is empty**; never overwrites a password |
| `CategorySeeder` | `firstOrCreate` on slug for all 36 navigation/sub categories |
| `SiteConfigSeeder` | Default brand/SEO configuration values |
| `SiteReleaseSeeder` | Five release records `v1.0.0`–`v1.0.4` |
| `ContentSeeder` | Parses `content/**/*.md` frontmatter, converts Markdown to safe HTML, upserts by slug; never downgrades an existing PUBLISHED status; registers `template_file` rows from `manifest.json` |

All seeders are idempotent and safe to re-run on every deployment.

## Relationships

- `article.category_id` / `template.category_id` / `resource.category_id` → `resource_category.id` (application-level, no FK constraint so content can be moved freely)
- `template_file.template_id` → `template.id`
- `resource_tag_relation` → `resource_tag` + `resource`
- `article_resource_relation` → `article` + `resource`
- `resource_click.resource_id` → `resource.id`

## Isolation rules

Only the `newsbrige` database and the `newsbrige@127.0.0.1` account are used.
Redis uses the `newsbrige:` / `newsbrige:cache:` prefixes for session and cache
keys. No deployment step drops a database, alters the shared DB account, or
issues `FLUSHALL` / `FLUSHDB`.
