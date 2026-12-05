#!/usr/bin/env python3
"""Scrape sabar.sch.id pages listed in ./url-list into ./scrape/*.md.

Keeps only page content: drops top bar, masthead/menu, footer, floating CTA,
images, layout and scripts. See --help.
"""
from __future__ import annotations

import argparse
import json
import re
import sys
import time
import urllib.request
from pathlib import Path
from urllib.parse import urlparse

from bs4 import BeautifulSoup, Tag

ROOT = Path(__file__).resolve().parent
DEFAULT_LIST = ROOT / "url-list"
DEFAULT_OUT = ROOT / "scrape"

# Page-chrome modules that never belong to the content.
CHROME_MODULES = {"pb-mod-menu", "pb-mod-site-logo", "pb-mod-floating-cta"}
# Page-chrome sections (top bar, masthead, footer), matched on section classes.
CHROME_SECTION_CLASSES = {"pb-ps58", "pb-ps59", "pb-ps60"}

CONTENT_MODULES = (
    "pb-mod-breadcrumbs",
    "pb-mod-heading",
    "pb-mod-rich-text",
    "pb-mod-blurb",
    "pb-mod-accordion",
    "pb-mod-blockquote",
    "pb-mod-list",
    "pb-mod-table",
    "pb-mod-asis-stats",
    "pb-mod-asis-foundation-units",
    "pb-mod-timeline",
    "pb-mod-image",
    "pb-mod-gallery",
    "pb-mod-button",
    "pb-mod-icon-list",
    "pb-mod-posts",
    "pb-mod-tabs",
    "pb-mod-feature",
    "pb-mod-card",
    "pb-mod-testimonial",
    "pb-mod-price",
    "pb-mod-faq",
)

HEADING_TAGS = {"h1", "h2", "h3", "h4", "h5", "h6"}


# ---------------------------------------------------------------- parsing list
def parse_url_list(path: Path) -> list[dict]:
    """Split a file of concatenated YAML blocks into entries."""
    blocks = re.split(r"(?m)^---\s*$", path.read_text(encoding="utf-8"))
    entries: list[dict] = []
    for block in blocks:
        entry: dict = {}
        for line in block.splitlines():
            m = re.match(r"^(title|type|status|source_url):\s*(.*)$", line.strip())
            if not m:
                continue
            entry[m.group(1)] = m.group(2).strip().strip('"').strip("'")
        url = entry.pop("source_url", None)
        if not url:
            continue
        entry["url"] = url
        entry.setdefault("title", slug_from_url(url))
        entry.setdefault("type", "uncategorized")
        entry.setdefault("status", "needs_review")
        entries.append(entry)
    return entries


def slug_from_url(url: str) -> str:
    path = urlparse(url).path.strip("/")
    return path.rsplit("/", 1)[-1] or urlparse(url).netloc


def output_name(entry: dict) -> str:
    parsed = urlparse(entry["url"])
    return re.sub(r"[^a-z0-9]+", "-", parsed.path.strip("/").lower()).strip("-") or "index"


# ------------------------------------------------------------------- fetching
def fetch(url: str, ua: str, retries: int = 3) -> str:
    last: Exception | None = None
    for attempt in range(retries):
        try:
            req = urllib.request.Request(url, headers={"User-Agent": ua, "Accept": "text/html"})
            with urllib.request.urlopen(req, timeout=30) as resp:
                return resp.read().decode("utf-8", errors="replace")
        except Exception as exc:  # noqa: BLE001
            last = exc
            time.sleep(1.5 * (attempt + 1))
    raise RuntimeError(f"fetch failed for {url}: {last}")


# ---------------------------------------------------------------- extraction
def is_module(tag: Tag, name: str) -> bool:
    return name in (tag.get("class") or [])


def has_module_ancestor(tag: Tag) -> bool:
    """True when the tag sits inside a content module (e.g. a section wrapper)."""
    parent = tag.parent
    while parent is not None and parent.name:
        if any(c in CONTENT_MODULES for c in parent.get("class") or []):
            return True
        parent = parent.parent
    return False


def text_of(tag: Tag) -> str:
    return re.sub(r"\s+", " ", tag.get_text(" ", strip=True)).strip()


def inline_md(node: Tag) -> str:
    parts: list[str] = []
    for child in node.children:
        if isinstance(child, str):
            parts.append(child)
        elif child.name in ("a",):
            label = re.sub(r"\s+", " ", child.get_text(" ", strip=True))
            href = child.get("href", "")
            if href and label and not href.startswith("#"):
                parts.append(f"[{label}]({href})")
            else:
                parts.append(label)
        elif child.name in ("strong", "b"):
            parts.append(f"**{inline_md(child)}**")
        elif child.name in ("em", "i"):
            parts.append(f"*{inline_md(child)}*")
        elif child.name == "br":
            parts.append("\n")
        else:
            parts.append(inline_md(child))
    return re.sub(r"[ \t]+", " ", "".join(parts))


def clean_paragraph(text: str) -> str:
    return re.sub(r"\s+", " ", text).strip()


def rich_text_blocks(mod: Tag) -> list[str]:
    blocks: list[str] = []
    for node in mod.find_all(["p", "li", "ul", "ol"], recursive=True):
        if node.name == "p" and node.find_parent("li"):
            continue
        if node.name in ("ul", "ol"):
            continue
        text = clean_paragraph(inline_md(node))
        if text:
            blocks.append(text)
    for ul in mod.find_all(["ul", "ol"], recursive=True):
        items = [clean_paragraph(inline_md(li)) for li in ul.find_all("li", recursive=False)]
        items = [i for i in items if i]
        if items:
            blocks.append("\n".join(f"- {i}" for i in items))
    if not blocks:
        text = clean_paragraph(inline_md(mod))
        if text:
            blocks.append(text)
    return blocks


def page_content(html: str) -> tuple[str, list[str], str | None]:
    soup = BeautifulSoup(html, "html.parser")
    meta_desc = soup.find("meta", attrs={"name": "description"})
    description = meta_desc.get("content", "").strip() if meta_desc else None

    sections = [
        s
        for s in soup.select("section.pb-section")
        if not (set(s.get("class") or []) & CHROME_SECTION_CLASSES)
    ]

    md_lines: list[str] = []
    headings: list[str] = []
    h1_done = False

    for section in sections:
        for mod in section.select(", ".join(f".{c}" for c in CONTENT_MODULES)):
            if has_module_ancestor(mod):
                continue
            classes = set(mod.get("class") or [])
            if classes & CHROME_MODULES:
                continue
            if mod.select_one(", ".join(f".{c}" for c in CONTENT_MODULES)):
                continue  # wrapper around child modules; children handle the content

            if "pb-mod-breadcrumbs" in classes:
                continue  # navigation trail, not content

            if "pb-mod-heading" in classes:
                h = mod.find(HEADING_TAGS)
                if not h:
                    continue
                level = int(h.name[1])
                text = clean_paragraph(inline_md(h)) or text_of(h)
                if not text:
                    continue
                headings.append(text)
                if level == 1:
                    if h1_done:
                        level = 2
                    h1_done = True
                md_lines.append(f"{'#' * level} {text}")

            elif "pb-mod-rich-text" in classes:
                if "Halaman terkait" in headings[-1:]:
                    continue
                for block in rich_text_blocks(mod):
                    md_lines.append(block)

            elif "pb-mod-blockquote" in classes:
                quote = text_of(mod)
                if quote:
                    md_lines.append("> " + quote)

            elif "pb-mod-blurb" in classes:
                title = mod.select_one(".pb-blurb-title")
                body = mod.select_one(".pb-blurb-body")
                if title:
                    level = 4
                    md_lines.append(f"{'#' * level} {text_of(title)}")
                    headings.append(text_of(title))
                    if body:
                        t = clean_paragraph(inline_md(body))
                        if t:
                            md_lines.append(t)
                else:
                    t = clean_paragraph(inline_md(mod))
                    if t:
                        md_lines.append(t)

            elif "pb-mod-accordion" in classes:
                for item in mod.select(".pb-acc-item"):
                    summary = item.select_one("summary") or item.select_one(".pb-acc-title")
                    body = item.select_one(".pb-acc-body")
                    if not summary:
                        continue
                    q = text_of(summary)
                    md_lines.append(f"### {q}")
                    headings.append(q)
                    if body:
                        points = [p for p in body.find_all(["p", "li"]) if not p.find_parent("li") or p.name == "li"]
                        for p in points:
                            t = clean_paragraph(inline_md(p))
                            if t:
                                md_lines.append(t)
                        if not points:
                            t = clean_paragraph(inline_md(body))
                            if t:
                                md_lines.append(t)

            elif "pb-mod-list" in classes:
                for li in mod.find_all("li"):
                    t = clean_paragraph(inline_md(li))
                    if t:
                        md_lines.append(f"- {t}")

            elif "pb-mod-table" in classes:
                table = mod.find("table")
                if not table:
                    continue
                rows = []
                for tr in table.find_all("tr"):
                    cells = [text_of(c) for c in tr.find_all(["th", "td"])]
                    if cells:
                        # pad short rows so the Markdown table stays rectangular
                        rows.append(cells)
                width = max(len(r) for r in rows) if rows else 0
                rows = [r + [""] * (width - len(r)) for r in rows]
                if rows:
                    md_lines.append("| " + " | ".join(rows[0]) + " |")
                    md_lines.append("|" + "|".join("---" for _ in rows[0]) + "|")
                    for row in rows[1:]:
                        md_lines.append("| " + " | ".join(row) + " |")

            elif "pb-mod-stats" in classes:
                stats = []
                for stat in mod.select(".pb-stat"):
                    value = stat.select_one(".pb-stat-value")
                    label = stat.select_one(".pb-stat-label")
                    if value and label:
                        stats.append(f"- **{text_of(value)}** — {text_of(label)}")
                if stats:
                    md_lines.append("\n".join(stats))

            elif "pb-mod-timeline" in classes:
                for item in mod.select(".pb-tl-item"):
                    t = text_of(item)
                    if t:
                        md_lines.append(f"- {t}")

            elif "pb-mod-asis-stats" in classes:
                title = mod.find("h2", class_="pb-sec-title")
                if title:
                    md_lines.append(f"### {text_of(title)}")
                stats = []
                for stat in mod.select(".pb-stat"):
                    value = stat.select_one(".pb-stat-value")
                    label = stat.select_one(".pb-stat-label")
                    if value and label:
                        stats.append(f"- **{text_of(value)}** — {text_of(label)}")
                if stats:
                    md_lines.append("\n".join(stats))
                scope = mod.select_one(".pb-stat-scope")
                if scope:
                    t = text_of(scope)
                    if t:
                        md_lines.append(f"_{t}_")

            elif "pb-mod-asis-foundation-units" in classes:
                for card in mod.select(".pb-ab-card"):
                    title_node = card.select_one(".pb-ab-card-title")
                    meta = card.select_one(".pb-ab-meta")
                    body = card.select_one(".pb-ab-body")
                    link = card.find("a")
                    if title_node and text_of(title_node):
                        headings.append(text_of(title_node))
                        md_lines.append(f"### {text_of(title_node)}")
                    if meta and text_of(meta):
                        md_lines.append(f"_{text_of(meta)}_")
                    if body:
                        b = text_of(body)
                        if b:
                            md_lines.append(b)
                    if link and link.get("href"):
                        md_lines.append(f"[{text_of(link)}]({link['href']})")

            elif "pb-mod-icon-list" in classes:
                items = [clean_paragraph(inline_md(i)) for i in mod.select(".pb-mod-icon-list-item")]
                items = [i for i in items if i]
                if items:
                    md_lines.extend(f"- {i}" for i in items)

            elif "pb-mod-gallery" in classes:
                for fig in mod.find_all("figcaption"):
                    t = text_of(fig)
                    if t:
                        md_lines.append(f"- {t}")

            elif "pb-mod-button" in classes:
                href = None
                for a in mod.find_all("a"):
                    href = a.get("href")
                    break
                label = text_of(mod)
                if href and label:
                    md_lines.append(f"[{label}]({href})")
                elif label:
                    md_lines.append(label)

    # strip masthead/footer leftovers from headings list
    body = "\n\n".join(_cut_related(_collapse(md_lines)))
    return body, headings, description


def _collapse(lines: list[str]) -> list[str]:
    """Drop empty, repeated and duplicated-heading lines."""
    out: list[str] = []
    seen_headings: set[str] = set()
    kept: list[tuple[str, str]] = []  # (kind, line)
    for line in lines:
        line = line.strip()
        if not line:
            continue
        if line.startswith("#") and not line.startswith("#!"):
            key = re.sub(r"^#+\s*", "", line).strip().lower()
            if key in seen_headings:
                continue
            seen_headings.add(key)
            kept.append(("h", line))
            continue
        if kept and kept[-1][1] == line:
            continue
        kept.append(("t", line))

    # prune heading runs that have no text before the next heading
    out: list[str] = []
    for i, (kind, line) in enumerate(kept):
        if kind == "h":
            nxt = kept[i + 1] if i + 1 < len(kept) else None
            prev = out[-1] if out else None
            if nxt is None and prev is None:
                continue
            if nxt is not None and nxt[0] == "h" and prev is None:
                continue
        out.append(line)
    return out


def _cut_related(lines: list[str]) -> list[str]:
    """Drop trailing 'Halaman terkait' navigation block (page bottom link grid)."""
    for i in range(len(lines) - 1, -1, -1):
        if lines[i].startswith("#") and "halaman terkait" in lines[i].lower():
            return lines[:i]
    return lines


def render_md(entry: dict, body: str) -> str:
    fm = [
        "---",
        f'title: "{entry["title"]}"',
        f'source_url: "{entry["url"]}"',
        f'type: "{entry["type"]}"',
        f'status: "{entry["status"]}"',
        "---",
        "",
    ]
    return "\n".join(fm) + body.rstrip() + "\n"


def existing_front_matter(path: Path) -> str | None:
    if not path.exists():
        return None
    text = path.read_text(encoding="utf-8")
    m = re.match(r"---\n.*?\n---\n", text, re.S)
    return m.group(0) if m else None


def main() -> int:
    ap = argparse.ArgumentParser(description=__doc__)
    ap.add_argument("--list", type=Path, default=DEFAULT_LIST)
    ap.add_argument("--out", type=Path, default=DEFAULT_OUT)
    ap.add_argument("--delay", type=float, default=1.0, help="seconds between requests")
    ap.add_argument("--only", default="", help="comma-separated path substrings to filter")
    ap.add_argument("--keep-front-matter", action="store_true", help="keep existing YAML front matter verbatim")
    ap.add_argument("--ua", default="Mozilla/5.0 (compatible; sabar-content-importer/1.0)")
    args = ap.parse_args()

    entries = parse_url_list(args.list)
    if args.only:
        needles = [n.strip() for n in args.only.split(",") if n.strip()]
        entries = [e for e in entries if any(n in e["url"] for n in needles)]
    if not entries:
        print("no entries found", file=sys.stderr)
        return 1

    args.out.mkdir(parents=True, exist_ok=True)
    report = []
    for i, entry in enumerate(entries, 1):
        url = entry["url"]
        name = output_name(entry)
        target = args.out / f"{name}.md"
        print(f"[{i}/{len(entries)}] {url}")
        try:
            html = fetch(url, args.ua)
            body, headings, description = page_content(html)
        except Exception as exc:  # noqa: BLE001
            print(f"  ! {exc}", file=sys.stderr)
            report.append({"url": url, "file": str(target), "ok": False, "error": str(exc)})
            continue
        if not body.strip():
            print("  ! no content extracted", file=sys.stderr)
            report.append({"url": url, "file": str(target), "ok": False, "error": "empty"})
            continue
        content = render_md(entry, body)
        if args.keep_front_matter:
            fm = existing_front_matter(target)
            if fm:
                content = fm + content.split("---\n", 2)[-1].lstrip("\n")
        target.write_text(content, encoding="utf-8")
        words = len(body.split())
        shown = target.relative_to(ROOT) if ROOT in target.parents else target
        print(f"  -> {shown} ({words} words)")
        report.append({"url": url, "file": str(target), "ok": True, "words": words, "description": description})
        time.sleep(args.delay)

    ok = sum(1 for r in report if r["ok"])
    print(f"\ndone: {ok}/{len(report)} written")
    (ROOT / "_scrape-report.json").write_text(json.dumps(report, indent=2, ensure_ascii=False), encoding="utf-8")
    return 0 if ok == len(report) else 2


if __name__ == "__main__":
    raise SystemExit(main())
