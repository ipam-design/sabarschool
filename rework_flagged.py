#!/usr/bin/env python3
"""Re-run the rewrite for files whose facts or copied spans failed the check.

Reads the current ./scrape files, compares them with ./scrape.orig, and sends
only the flagged ones back to the model with corrective feedback.
"""
from __future__ import annotations

import sys
from pathlib import Path

import paraphrase_notes as P


def main() -> int:
    key = P.API_KEY_FILE.read_text().strip() if P.API_KEY_FILE.exists() else None
    router = P.Router(P.DEFAULT_BASE, P.DEFAULT_MODEL, key, timeout=420)
    flagged = []
    for orig in sorted(P.BACKUP.glob("*.md")):
        current = P.SRC / orig.name
        if not current.exists():
            continue
        source_body = P.split_doc(orig.read_text(encoding="utf-8"))[1]
        body = P.split_doc(current.read_text(encoding="utf-8"))[1]
        problems = {
            "missing_facts": P.missing_facts(source_body, body),
            "copied_span": P.longest_shared_span(source_body, body),
        }
        if problems["missing_facts"] or problems["copied_span"]:
            flagged.append((current, problems))

    print(f"{len(flagged)} file(s) need rework")
    for i, (path, problems) in enumerate(flagged, 1):
        print(f"[{i}/{len(flagged)}] {path.name}", flush=True)
        try:
            result = P.rework(router, path, problems)
            print(f"  -> improved={result['improved']} {result['before']} -> {result['after']}", flush=True)
        except Exception as exc:  # noqa: BLE001
            print(f"  ! {exc}", file=sys.stderr, flush=True)
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
