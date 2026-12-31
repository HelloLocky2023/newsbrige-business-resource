# Newsbrige SEO Implementation

## Implemented in code

| Requirement | Implementation |
|---|---|
| Per-page Title / Meta Description | `<x-seo>` component (`resources/views/components/seo.blade.php`) with per-record `seo_title` / `seo_description`, falling back to sensible defaults |
| Canonical URL | `<x-seo :canonical="...">` on every page, using `route()` and `APP_URL` |
| Open Graph / Twitter Card | `og:type`, `og:title`, `og:description`, `og:url`, `og:site_name`, `twitter:card`, `twitter:title`, `twitter:description` |
| XML Sitemap | `/sitemap.xml` (`SeoController::sitemap`), published articles, case studies, templates, tools, categories and static pages |
| Robots.txt | `/robots.txt` with sitemap reference |
| RSS | **Intentionally not exposed.** No route, no `<link rel="alternate">` feed discovery, no footer link, and Nginx returns 404 with `no-store` for `/rss.xml` |
| Image ALT | All images/icons in Blade use `alt` or are decorative SVG with `aria-hidden` |
| Breadcrumb | `<x-breadcrumbs>` component, mirrored by `BreadcrumbList` JSON-LD |
| Schema.org | `Organization`, `WebSite` + `SearchAction`, `Article`, `BreadcrumbList`, and `FAQPage` **only** when the article HTML actually contains a parsed FAQ section |
| Article schema | headline, description, datePublished, dateModified, author (Organization), mainEntityOfPage |
| 404 | `errors/404.blade.php`, plus `Route::fallback` returning 404 |
| 301 redirects | `site_redirect` table + `HandleRedirects` middleware (301/302 per row), managed in the admin |
| Semantic slugs | kebab-case slugs on all content; validated by `check_content.py` |
| Mobile | Responsive CSS in `resources/css/app.css`, viewport meta, mobile menu in `resources/js/app.js` |
| Performance | Vite minified/versioned assets, long-lived immutable cache headers for `/build/`, gzip, no render-blocking third-party scripts |
| Images / lazy loading | No heavy raster assets in the first release; `loading="lazy"` used where images appear |
| Internal linking | Article "Related Resources", sidebar related tools/templates, module and category pages, homepage sections |
| GA4 / GSC | **Reserved only.** `GA4_MEASUREMENT_ID` and `GOOGLE_SITE_VERIFICATION` are empty in `.env.example`; script/meta tags render only when actually configured. No analytics integration is claimed. |

## URL map

```
/                       Home
/start-a-business       Start a Business
/run-a-business         Run a Business
/grow-a-business        Grow a Business
/category/{slug}        Category listing
/articles/{slug}        Article detail (also case studies)
/case-studies           Case Studies index
/case-studies/{slug}    Case study detail
/templates              Template index
/templates/{slug}       Template detail + downloads
/tools-resources        Tools index
/tools-resources/{slug} Tool detail
/search?q=              Search articles, templates, tools
/about-us /privacy /terms /disclaimer /copyright /contact
/sitemap.xml /robots.txt
/admin                  Admin (noindex by robots directives)
/rss.xml                404 by design (feed not public)
/api/v1/*               RESTful API
```

## Search behaviour

`SearchController` queries only `PUBLISHED` articles, templates and resources,
with pagination and an explicit no-results state. The API mirrors this rule.

## Editorial checks

`scripts/python/check_content.py` enforces SEO title ≤60 characters,
meta descriptions 70–160 characters, semantic slugs, valid category slugs,
minimum word counts, ≥5 H2 sections, FAQ + Conclusion sections, Markdown
tables, no duplicate titles/opening paragraphs, no AI clichés and flags
possible unsupported claims for human review. Current library: 0 errors,
0 warnings.
