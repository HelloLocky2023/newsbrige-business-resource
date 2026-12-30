#!/usr/bin/env python3
"""English / SEO / factual-hygiene checks for the Newsbrige content library.

Auxiliary tool only. It never modifies content; it reports issues and exits
non-zero when a blocking error is found so it can be wired into CI or a
pre-deploy check.

Usage:
    python3 scripts/python/check_content.py [--strict] [--json report.json]
"""
from __future__ import annotations

import argparse
import json
import pathlib
import re
import sys
from collections import Counter, defaultdict

ROOT = pathlib.Path(__file__).resolve().parents[2]
CONTENT = ROOT / "content"

# Slugs created by database/seeders/CategorySeeder.php (Laravel Str::slug output)
CATEGORY_SLUGS = {
    "startup-ideas", "online-business", "business-planning", "market-research", "business-launch",
    "business-operations", "business-management", "project-management", "financial-management",
    "business-automation", "sop-workflow",
    "marketing-strategy", "seo-content-marketing", "email-marketing", "lead-generation",
    "sales-strategy", "customer-retention",
    "business-plan-templates", "financial-templates", "budget-templates", "marketing-templates",
    "project-management-templates", "sop-templates",
    "business-software", "crm-tools", "accounting-tools", "marketing-tools", "seo-tools",
    "automation-tools", "ai-business-tools",
    "startup-case-studies", "small-business-case-studies", "saas-growth-case-studies",
    "e-commerce-case-studies",
}

REQUIRED = {
    "articles": ["title", "slug", "module", "category", "summary", "seo_title", "seo_description"],
    "case-studies": ["title", "slug", "module", "category", "summary", "seo_title", "seo_description"],
    "tools": ["title", "slug", "category", "summary", "seo_title", "seo_description",
              "official_url", "pricing_info", "last_verified_at"],
    "templates": ["title", "slug", "category", "summary", "seo_title", "seo_description"],
}

MIN_WORDS = {"articles": 1100, "case-studies": 1200, "tools": 1000, "templates": 600}

AI_CLICHES = [
    "in today's fast-paced world", "in today's fast paced world", "delve into",
    "unlock the", "game-changer", "game changer", "it's important to note that",
    "it is important to note that", "in the ever-evolving", "landscape of",
    "revolutionize", "supercharge", "seamlessly", "elevate your",
    "at the end of the day", "look no further", "the power of",
]

# Phrases that suggest an unverifiable claim. These are WARN, not errors: a
# human editor decides whether the surrounding text substantiates them.
CLAIM_HINTS = [
    r"\bstudies (show|suggest|confirm)\b", r"\bresearch (shows|suggests)\b",
    r"\baccording to a (study|report|survey)\b", r"\b\d+%\s+of (businesses|companies|users|customers)\b",
    r"\bas of (january|february|march|april|may|june|july|august|september|october|november|december)\s+20\d\d\b",
    r"\baccessed (january|february|march|april|may|june|july|august|september|october|november|december)\s+20\d\d\b",
]


def parse(path: pathlib.Path) -> tuple[dict, str]:
    raw = path.read_text(encoding="utf-8")
    meta: dict[str, str] = {}
    body = raw
    m = re.match(r"^---\s*\n(.*?)\n---\s*\n(.*)$", raw, re.S)
    if m:
        for line in m.group(1).splitlines():
            if ":" in line:
                k, v = line.split(":", 1)
                meta[k.strip()] = v.strip().strip("\"'")
        body = m.group(2)
    return meta, body


def words(body: str) -> int:
    return len(re.findall(r"[A-Za-z][A-Za-z'\-]*", body))


def main() -> int:
    ap = argparse.ArgumentParser()
    ap.add_argument("--strict", action="store_true", help="treat warnings as errors")
    ap.add_argument("--json", dest="json_out", help="write a machine-readable report")
    args = ap.parse_args()

    errors: list[str] = []
    warnings: list[str] = []
    stats: dict[str, dict] = defaultdict(lambda: {"files": 0, "words": 0, "slugs": []})
    seen_slugs: dict[str, str] = {}
    first_paragraphs: dict[str, str] = {}
    titles: Counter = Counter()

    for folder in ("articles", "case-studies", "tools", "templates"):
        for path in sorted((CONTENT / folder).glob("*.md")):
            rel = f"content/{folder}/{path.name}"
            meta, body = parse(path)
            n = words(body)
            stats[folder]["files"] += 1
            stats[folder]["words"] += n

            for key in REQUIRED[folder]:
                if not meta.get(key):
                    errors.append(f"{rel}: missing frontmatter field '{key}'")

            slug = meta.get("slug", "")
            if slug:
                if slug in seen_slugs:
                    errors.append(f"{rel}: duplicate slug '{slug}' (also {seen_slugs[slug]})")
                seen_slugs[slug] = rel
                stats[folder]["slugs"].append(slug)
                if not re.fullmatch(r"[a-z0-9]+(?:-[a-z0-9]+)*", slug):
                    errors.append(f"{rel}: slug is not a semantic kebab-case slug")

            cat = meta.get("category", "")
            if cat and cat not in CATEGORY_SLUGS:
                errors.append(f"{rel}: category '{cat}' is not created by CategorySeeder")

            st = meta.get("seo_title", "")
            sd = meta.get("seo_description", "")
            if st and len(st) > 60:
                warnings.append(f"{rel}: seo_title is {len(st)} chars (target <= 60)")
            if sd and (len(sd) < 70 or len(sd) > 160):
                warnings.append(f"{rel}: seo_description is {len(sd)} chars (target 70-160)")

            if n < MIN_WORDS[folder]:
                errors.append(f"{rel}: only {n} words (minimum {MIN_WORDS[folder]})")

            if re.search(r"^#\s", body, re.M):
                errors.append(f"{rel}: body repeats an H1 (the page H1 comes from the title)")

            heads = re.findall(r"^##\s+(.+)$", body, re.M)
            if len(heads) < 5:
                errors.append(f"{rel}: only {len(heads)} H2 sections (minimum 5)")
            for h in ("FAQ", "Conclusion"):
                if not any(h.lower() in x.lower() for x in heads):
                    warnings.append(f"{rel}: no '{h}' section")

            low = body.lower()
            for phrase in AI_CLICHES:
                if phrase in low:
                    warnings.append(f"{rel}: AI cliché '{phrase}'")
            for pat in CLAIM_HINTS:
                if re.search(pat, low, re.I):
                    warnings.append(f"{rel}: possible unsupported claim matching /{pat}/ — verify source")

            if "|" not in body:
                warnings.append(f"{rel}: no Markdown table")

            title = meta.get("title", "")
            titles[title.lower()] += 1
            # Skip headings, tables of contents and tables; compare real prose only.
            para = next(
                (x.strip() for x in body.split("\n\n")
                 if len(x.strip()) > 80
                 and not x.lstrip().startswith(("#", "-", "*", "|", ">"))
                 and not re.match(r"^\d+\.", x.lstrip())),
                "",
            )
            first_paragraphs[rel] = re.sub(r"\s+", " ", para[:200].lower())

    for title, count in titles.items():
        if count > 1:
            errors.append(f"duplicate title across files: '{title}'")
    keys = list(first_paragraphs)
    for i, a in enumerate(keys):
        for b in keys[i + 1:]:
            if first_paragraphs[a] and first_paragraphs[a] == first_paragraphs[b]:
                errors.append(f"identical opening paragraph: {a} and {b}")

    # Template introductions must have real downloadable files behind them.
    manifest_path = CONTENT / "templates" / "manifest.json"
    files_dir = ROOT / "storage" / "app" / "public" / "templates"
    if manifest_path.is_file():
        manifest = json.loads(manifest_path.read_text())
        for entry in manifest:
            f = files_dir / entry.get("file", "")
            if not f.is_file() or f.stat().st_size == 0:
                errors.append(f"manifest entry {entry.get('slug')}: missing or empty file {f.name}")
            if entry.get("slug") not in seen_slugs:
                errors.append(f"manifest entry {entry.get('slug')}: no matching template introduction")

    report = {
        "stats": {k: {"files": v["files"], "words": v["words"], "slugs": sorted(v["slugs"])}
                  for k, v in stats.items()},
        "total_files": sum(v["files"] for v in stats.values()),
        "total_words": sum(v["words"] for v in stats.values()),
        "template_files": len(json.loads(manifest_path.read_text())) if manifest_path.is_file() else 0,
        "errors": errors,
        "warnings": warnings,
    }

    for k, v in report["stats"].items():
        print(f"{k:<14} {v['files']:>3} files  {v['words']:>7} words")
    print(f"{'TOTAL':<14} {report['total_files']:>3} files  {report['total_words']:>7} words")
    print(f"template files: {report['template_files']}")
    print(f"errors: {len(errors)}  warnings: {len(warnings)}")
    for e in errors:
        print("  ERROR  ", e)
    for w in warnings:
        print("  WARN   ", w)

    if args.json_out:
        out = pathlib.Path(args.json_out)
        out.parent.mkdir(parents=True, exist_ok=True)
        out.write_text(json.dumps(report, indent=2, ensure_ascii=False) + "\n")
        print("report written to", out)

    if errors or (args.strict and warnings):
        return 1
    return 0


if __name__ == "__main__":
    sys.exit(main())
