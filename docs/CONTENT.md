# Newsbrige Content Inventory

Generated from the authored Markdown library. Every row is seeded into MySQL by
`ContentSeeder`; every template row has a real downloadable file registered in
`content/templates/manifest.json`.

## Counts

| Module | Requirement | Delivered |
|---|---:|---:|
| Start a Business | ≥3 articles | 3 |
| Run a Business | ≥3 articles | 3 |
| Grow a Business | ≥3 articles | 3 |
| Templates | ≥3 usable templates + intros | 7 templates, 7 intros |
| Tools & Resources | ≥3 tool reviews | 3 |
| Case Studies | ≥3 case studies | 3 |
| Total long-form English pieces | ≥15 | 22 |

Quality gates (`scripts/python/check_content.py`): 0 errors, 0 warnings.
Total authored words: 34,067 (including frontmatter-independent body text).

## Guides (Start / Run / Grow)

| Slug | Title | Module / Category | Words |
|---|---|---|---:|
| `build-a-content-marketing-engine` | Build a Content Marketing Engine That Produces Customers, Not Just Posts | grow / seo-content-marketing | 1857 |
| `cash-flow-management-for-small-businesses` | Cash Flow Management for Small Businesses: A Practical System | run / financial-management | 1458 |
| `document-your-workflows-with-sops` | Document Your Workflows With SOPs: A Practical Guide for Small Teams | run / sop-workflow | 1809 |
| `email-marketing-for-small-businesses` | Email Marketing for Small Businesses: A Working System | grow / email-marketing | 2150 |
| `first-90-days-of-lead-generation` | Your First 90 Days of Lead Generation: A Measured Plan | grow / lead-generation | 2231 |
| `from-market-research-to-a-launch-checklist` | From Market Research to Launch: A 30-Day Checklist for a Small Business | start / business-launch | 1500 |
| `how-to-write-a-business-plan-that-actually-gets-used` | How to Write a Business Plan That Actually Gets Used | start / business-planning | 1447 |
| `small-business-operations-checklist` | The Weekly Operations Checklist That Keeps a Small Business Running | run / business-operations | 1223 |
| `validate-your-startup-idea-before-spending-money` | How to Validate a Startup Idea Before You Spend Money | start / startup-ideas | 1809 |

## Case Studies

| Slug | Title | Module / Category | Words |
|---|---|---|---:|
| `basecamp-shape-up-method` | Basecamp's Shape Up Method: A Documented Approach to Product Work | case_study / small-business-case-studies | 2351 |
| `buffer-public-transparency-playbook` | What Small Teams Can Learn From Buffer's Public Transparency Playbook | case_study / startup-case-studies | 2010 |
| `content-led-seo-documented-playbooks` | Content-Led SEO: What Documented Playbooks Actually Show | case_study / saas-growth-case-studies | 2038 |

## Tool Reviews

| Slug | Title | Module / Category | Words |
|---|---|---|---:|
| `google-search-console-for-business-owners` | Google Search Console: The Free SEO Tool Every Business Owner Should Use | null / seo-tools | 2020 |
| `notion-for-business-operations` | Notion for Business Operations: What It Does Well and Where It Stops | null / business-software | 2211 |
| `wave-accounting-for-small-business` | Wave Accounting for Small Business: Capabilities and Boundaries | null / accounting-tools | 2151 |

## Template Introductions

| Slug | Title | Module / Category | Words |
|---|---|---|---:|
| `business-operations-checklist` | Business Operations Checklist: Twelve Checks Across Six Areas | - / sop-templates | 729 |
| `business-plan-template` | Business Plan Template: A One-Page Working Plan | - / business-plan-templates | 1016 |
| `cash-flow-forecast-template` | Cash Flow Forecast Template: A Rolling 13-Week View | - / financial-templates | 818 |
| `employee-onboarding-checklist` | Employee Onboarding Checklist: From Day -5 to Day 30 | - / sop-templates | 763 |
| `marketing-plan-template` | Marketing Plan Template: One Segment, One Offer, Two Channels | - / marketing-templates | 841 |
| `startup-budget-template` | Startup Budget Template: One-Time Costs and First Three Months | - / budget-templates | 837 |
| `weekly-business-planner` | Weekly Business Planner: One Page Per Week | - / project-management-templates | 798 |

## Downloadable Template Files

| Template | File | Format | Size (bytes) |
|---|---|---|---:|
| `business-plan-template` | `business-plan-template.docx` | DOCX | 38036 |
| `startup-budget-template` | `startup-budget-template.xlsx` | XLSX | 6188 |
| `cash-flow-forecast-template` | `cash-flow-forecast-template.xlsx` | XLSX | 6645 |
| `marketing-plan-template` | `marketing-plan-template.docx` | DOCX | 37970 |
| `weekly-business-planner` | `weekly-business-planner.pdf` | PDF | 3379 |
| `business-operations-checklist` | `business-operations-checklist.csv` | CSV | 1041 |
| `employee-onboarding-checklist` | `employee-onboarding-checklist.csv` | CSV | 989 |

All seven files are original Newsbrige documents created by
`scripts/python/generate_templates.py` (python-docx / openpyxl / reportlab / csv).
No third-party template was copied. Downloads are served through the
`templates.download` controller route from `storage/app/public/templates/`,
with download counters on `template_file`.
