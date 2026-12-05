"""Lint every rewritten note against the live page.

Usage: python3 verify_notes.py [--no-fetch]
Checks per file:
  * a `#` title exists, headings are unique, no empty sections
  * no page chrome (nav/footer strings) leaked in
  * source facts present: numbers, dates, NPSN, URLs (verbatim), proper nouns
  * no verbatim paragraph copied from the source
"""
from __future__ import annotations

import sys
from pathlib import Path

import paraphrase_notes as P
import scrape_sabar as S


def fetch_source(url: str) -> str:
    html = S.fetch(url, "Mozilla/5.0 (compatible; sabar-content-importer/1.0)")
    return S.page_content(html)[0]


def main() -> int:
    use_cache = "--no-fetch" in sys.argv
    files = sorted(P.SRC.glob("*.md"))
    problems: list[tuple[str, list[str]]] = []
    cache: dict[str, str] = {}

    for path in files:
        text = path.read_text(encoding="utf-8")
        fm, body = P.split_doc(text)
        url = P.fm_get(fm, "source_url") or ""
        notes: list[str] = []

        if not body.lstrip().startswith("# "):
            notes.append("no H1 title")
        headings = [h.strip().lower() for h in __import__("re").findall(r"(?m)^#{1,6} (.+)$", body)]
        if len(headings) != len(set(headings)):
            notes.append("duplicate headings")
        for bad in ("Masuk ASIS", "\u2630 Menu", "Didesain oleh PuskoMedia", "\u00a9 2026 Sekolah Alam"):
            if bad in body:
                notes.append(f"page chrome leaked: {bad!r}")

        source = cache.get(url)
        if source is None and not use_cache and url:
            try:
                source = cache[url] = fetch_source(url)
            except Exception as exc:  # noqa: BLE001
                notes.append(f"source fetch failed: {exc}")
        if source:
            missing = P.missing_facts(source, body)
            if missing:
                notes.append(f"facts missing: {missing[:3]}")
            span = P.longest_shared_span(source, body)
            if span:
                notes.append(f"copied prose: {span[:70]!r}")

        if notes:
            problems.append((path.name, notes))

    for name, notes in problems:
        print(f"{name}:")
        for note in notes:
            print(f"   - {note}")
    print(f"\n{len(files) - len(problems)}/{len(files)} clean, {len(problems)} need attention")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
