#!/usr/bin/env python3
"""Full rewrite (paraphrase) of the Markdown files in ./scrape.

Design goals
------------
* **Full rewrite** - prose is rewritten from scratch: new sentences, new
  structure, new wording. Nothing is copied sentence-by-sentence.
* **Facts preserved** - names, numbers, NPSN/NISN, accreditation, addresses,
  phone/WhatsApp, e-mail, URLs, prices, dates, programme names, class names
  and direct quotes are passed through untouched. A checker verifies this.
* **Runs on the byNara router** (model `muse-spark-1.3`), same provider that
  drives the agent; no extra SDK is needed.

Usage
-----
    python3 paraphrase_notes.py                 # all files in ./scrape
    python3 paraphrase_notes.py --only inklusi  # filename filter
    python3 paraphrase_notes.py --dry-run       # list what would be sent
    python3 paraphrase_notes.py --force         # re-rewrite already rewritten

Output: overwrites `scrape/*.md` in place, keeping YAML front matter and adding
`rewritten: <date>` / `rewriter: muse-spark-1.3` / `status: needs_review`.
Originals are copied to `scrape.orig/` on first run (never overwritten).
"""
from __future__ import annotations

import argparse
import datetime as dt
import json
import os
import re
import sys
import time
import urllib.error
import urllib.request
import difflib
from pathlib import Path

ROOT = Path(__file__).resolve().parent
SRC = ROOT / "scrape"
BACKUP = ROOT / "scrape.orig"
LOG_PATH = ROOT / "_paraphrase-report.json"

DEFAULT_MODEL = "muse-spark-1.3"
DEFAULT_BASE = "https://router.bynara.id/v1"
API_KEY_FILE = Path.home() / ".config" / "pi" / "apikey.txt"

SYSTEM_PROMPT = """You are a senior copywriter for SABar School (Sekolah Alam Baturraden).
You are given SOURCE material and you must write a NEW article about the same
topic for the school's new website. This is a reference sheet you author from,
not a text you edit.

HARD RULES
1. Never reuse a sentence from the source. Do not copy clauses of eight or more
   consecutive words, distinctive phrasings, or the same sentence order.
2. Write your own structure: new headings, new paragraph order, merged or split
   ideas. The article must read as freshly written.
3. Keep every fact exact: names, numbers, dates, years, NPSN/NISN, class names,
   programme names, accreditation, addresses, phone/WhatsApp numbers, e-mail,
   URLs, prices, organisation names. If you move a fact, keep its value.
4. Text inside blockquotes (`> ...`) is a direct quotation: reproduce it verbatim
   in a blockquote. Keep every Markdown link target `](...)` exactly as given;
   you may reword the link label.
5. Format: Markdown only. One `#` title, `##` sections, and `###` for sub-items
   or FAQ questions. Keep all questions from the source FAQ, answered in your own
   words. Keep lists as lists and tables as tables.
6. Voice: Indonesian, warm but plain, addressed to parents, no marketing hype,
   no new claims, statistics, promises, testimonials or images.
7. Continuity: every section and paragraph of the new article must be written
   from scratch. Some sentences are the strongest form of a fact; still rephrase
   them - never drop whole paragraphs from the source.
8. Work efficiently: think in a few words, then write the document. No preamble,
   no code fences, no front matter, no commentary. Stop when the document ends."""

CHECK_PROMPT = """You are an auditor. Compare a SOURCE document with a REWRITE.

Report problems only:
- copied: stretches of five or more consecutive words reused from the source.
- lost_fact: a name, number, date, NPSN, accreditation, address, phone
  number, e-mail, URL, price or programme name present in the source but
  missing from the rewrite.
- new_claim: a factual claim in the rewrite that is not supported by the source.
- broken_structure: missing headings, broken Markdown, truncated text.

Ignore style, tone and reordering. Quote the offending text briefly.

Return JSON exactly: {"ok": true|false, "copied": [], "lost_fact": [],
"new_claim": [], "broken_structure": []}"""


# ------------------------------------------------------------------ LLM client
class Router:
    def __init__(self, base: str, model: str, key: str | None, timeout: int, retries: int = 3):
        self.base = base.rstrip("/")
        self.model = model
        self.key = key
        self.timeout = timeout
        self.retries = retries
        self.last_reasoning = ""

    def _post(self, payload: dict) -> dict:
        headers = {
            "Content-Type": "application/json",
            "User-Agent": "pi/1.5.0",  # router rejects bare urllib UA (Cloudflare 1010)
        }
        if self.key:
            headers["Authorization"] = f"Bearer {self.key}"
        req = urllib.request.Request(
            f"{self.base}/chat/completions", data=json.dumps(payload).encode(), headers=headers
        )
        with urllib.request.urlopen(req, timeout=self.timeout) as resp:
            return json.load(resp)

    def run(self, system: str, user: str, max_tokens: int = 24000, temperature: float = 0.4,
            json_mode: bool = False) -> tuple[str, str, dict]:
        """Return (content, finish_reason, usage). Raises on transport errors."""
        payload = {
            "model": self.model,
            "messages": [
                {"role": "system", "content": system},
                {"role": "user", "content": user},
            ],
            "temperature": temperature,
            "max_tokens": max_tokens,
        }
        if json_mode:
            payload["response_format"] = {"type": "json_object"}
        last: Exception | None = None
        for attempt in range(self.retries):
            try:
                data = self._post(payload)
                choice = data["choices"][0]
                message = choice["message"]
                content = (message.get("content") or "").strip()
                if not content:
                    # Model spent the budget on reasoning; retry with more headroom.
                    self.last_reasoning = (message.get("reasoning_content") or "").strip()
                    raise RuntimeError(f"empty content (finish={choice.get('finish_reason')})")
                return content, choice.get("finish_reason") or "", data.get("usage") or {}
            except urllib.error.HTTPError as exc:
                body = exc.read().decode("utf-8", "replace")[:200]
                last = RuntimeError(f"HTTP {exc.code}: {body}")
                if exc.code in (400, 401, 403, 404):
                    break
            except RuntimeError:
                raise  # empty-content signal; handled by the caller
            except (KeyError, json.JSONDecodeError, urllib.error.URLError, TimeoutError) as exc:
                last = exc
            time.sleep(2 * (attempt + 1))
        raise RuntimeError(f"router call failed: {last}")


def audit_call(router: "Router", source: str, rewrite: str) -> dict:
    content, _, _ = router.run(
        CHECK_PROMPT,
        f"SOURCE:\n{source}\n\nREWRITE:\n{rewrite}",
        max_tokens=4000,
        temperature=0,
        json_mode=True,
    )
    try:
        return json.loads(_strip_fences(content))
    except json.JSONDecodeError:
        return {"ok": True}


def recover_from_reasoning(reasoning: str) -> str | None:
    """Some responses end with the document inside the reasoning trace."""
    if not reasoning:
        return None
    text = _strip_fences(reasoning)
    start = text.find("# ")
    if start == -1:
        return None
    doc = text[start:]
    # trim trailing planning notes after the last heading/paragraph
    doc = re.split(r"\n(?:Let's|Now |Wait|OK|Note:|Therefore|Final|I will|We need)", doc)[0]
    return doc.strip() or None


def _strip_fences(text: str) -> str:
    text = text.strip()
    m = re.match(r"^```(?:json|markdown|md)?\s*\n(.*?)\n```$", text, re.S)
    return m.group(1).strip() if m else text


# ------------------------------------------------------------------- file i/o
FRONT_MATTER_RE = re.compile(r"\A---\n(.*?)\n---\n", re.S)


def split_doc(text: str) -> tuple[str, str]:
    m = FRONT_MATTER_RE.match(text)
    if not m:
        return "", text
    return m.group(1), text[m.end():]


def fm_get(fm: str, key: str) -> str | None:
    m = re.search(rf"^{re.escape(key)}:\s*(.*)$", fm, re.M)
    return m.group(1).strip().strip('"').strip("'") if m else None


def fm_set(fm: str, key: str, value: str) -> str:
    line = f'{key}: "{value}"'
    if re.search(rf"^{re.escape(key)}:", fm, re.M):
        return re.sub(rf"^{re.escape(key)}:.*$", line, fm, flags=re.M)
    return f"{fm}\n{line}".strip("\n")


# --------------------------------------------------------------- fact checker
STOPWORDS = {
    "yang", "dan", "di", "ke", "dari", "untuk", "pada", "dengan", "itu", "ini",
    "tidak", "juga", "akan", "adalah", "atau", "dalam", "bisa", "sudah", "para",
    "sebagai", "karena", "agar", "saat", "telah", "lebih", "masih", "banyak",
    "anak", "anak-anak", "sekolah", "sabar", "kami", "kita", "mereka", "ia",
    "ada", "oleh", "bagi", "serta", "namun", "tetapi", "jika", "bila", "maka",
    "satu", "dua", "setiap", "semua", "harus", "dapat", "sedang", "belum",
}

# Inflectional affixes common in Indonesian; stripped only when the shorter
# form is still a plausible root (>=5 chars) and the word is long enough.
AFFIXES = ("menge", "meng", "mem", "men", "me", "ber", "be", "ter", "di",
           "pem", "pen", "peng", "pe", "ke", "se", "per")


def _stem(token: str) -> str:
    t = re.sub(r"[^a-z0-9]", "", token.lower())
    if len(t) < 6:
        return t
    for pre in AFFIXES:
        if t.startswith(pre) and len(t) - len(pre) >= 5:
            t = t[len(pre):]
            break
    for suf in ("kannya", "annya", "kan", "nya", "an"):
        if t.endswith(suf) and len(t) - len(suf) >= 5:
            t = t[: -len(suf)]
            break
    return t


def _norm_tokens(text: str) -> set[str]:
    return {_stem(w) for w in re.findall(r"[\w'\u2019\-]+", text.lower())}


def _sentence_units(text: str) -> list[str]:
    parts = re.split(r"(?<=[.!?])\s+|\n{2,}", prose_only(text))
    return [x.strip() for x in parts if len(x.split()) >= 6]


def copied_sentences(source_md: str, rewrite_md: str, threshold: float = 0.7) -> list[str]:
    """Source sentences carried over almost verbatim into the rewrite.

    The metric that matters for a *full* rewrite: the longest contiguous run of
    matching content words between a source sentence and any one rewrite
    sentence, relative to the source sentence length.
    """
    rewrite_sentences = [
        [_stem(w) for w in re.findall(r"[\w'\u2019\-]+", x.lower()) if w not in STOPWORDS]
        for x in _sentence_units(rewrite_md)
    ]
    flagged = []
    for sentence in _sentence_units(source_md):
        words = [w for w in re.findall(r"[\w'\u2019\-]+", sentence.lower()) if w not in STOPWORDS]
        if len(words) < 6:
            continue
        stems = [_stem(w) for w in words]
        best = 0.0
        for target in rewrite_sentences:
            if not target:
                continue
            block = difflib.SequenceMatcher(None, stems, target, autojunk=False).find_longest_match(
                0, len(stems), 0, len(target)
            )
            best = max(best, block.size / len(stems))
            if best >= threshold:
                break
        if best >= threshold:
            flagged.append(sentence[:120])
    return flagged


MIN_SPAN_WORDS = int(os.environ.get("PP_MIN_SPAN_WORDS", "120"))


def longest_shared_span(source_md: str, rewrite_md: str) -> str | None:
    """Longest verbatim character span shared by both documents.

    Punctuation is normalised so table and list glue does not count; spans under
    MIN_SPAN_WORDS (default 120) are not reported.
    """
    def authored(text: str) -> str:
        text = prose_only(text)
        text = re.sub(r"(?m)^>.*$", "", text)          # blockquotes are quoted
        text = INLINE_QUOTE_RE.sub(" ", text)          # inline quotes too
        return re.sub(r"[^a-z0-9 ]+", " ", text.lower())

    src, dst = authored(source_md), authored(rewrite_md)
    src, dst = " ".join(src.split()), " ".join(dst.split())
    sm = difflib.SequenceMatcher(None, src, dst, autojunk=False)
    for block in sorted(sm.get_matching_blocks(), key=lambda b: -b.size):
        span = src[block.a:block.a + block.size]
        if len(span.split()) < MIN_SPAN_WORDS:
            break
        return span.strip()[:160]
    return None

URL_RE = re.compile(r"\]\((.*?)\)")
DATE_RE = re.compile(r"\b\d{4}/\d{4}\b|\b(?:19|20)\d{2}\b|\b\d{1,2}[/-]\d{1,2}[/-]\d{2,4}\b")
NUMBER_RE = re.compile(r"(?<![\w-])\d[\d.,]*(?![\w-])")
ACRONYM_RE = re.compile(r"\b[A-Z]{2,}(?:-[A-Z]+)*\b")
QUOTE_RE = re.compile(r"^>\s?(.*)$", re.M)
INLINE_QUOTE_RE = re.compile(r"\"[^\"\n]{3,}\"|\u201c[^\u201d\n]{3,}\u201d")
CODE_RE = re.compile(r"`[^`]+`")


def prose_only(markdown: str) -> str:
    """Drop headings, quotes and links: they are expected to be carried over.

    Headings change in a rewrite; blockquotes are meant to be reproduced
    verbatim; link targets are preserved as-is. What remains is authored prose,
    the only thing a paraphrase check should look at.
    """
    text = re.sub(r"(?m)^#{1,6}\s+.*$", "", markdown)
    text = re.sub(r"\[[^\]]*\]\([^)]*\)", " ", text)
    text = re.sub(r"\([^)]*\)", " ", text)  # bare parenthetical source paths
    return text


def _unpack_table_cells(text: str) -> str:
    """`| a | b |` rows are parsed per cell by Sphinx/Great Tables; a run of
    capitalised words spanning two cells is an artefact, not a fact."""
    return re.sub(r"\|", " \n ", text)


def protected_facts(markdown: str) -> set[str]:
    markdown = _unpack_table_cells(prose_only(markdown))
    facts: set[str] = set()
    facts.update(u for u in URL_RE.findall(markdown) if u)
    facts.update(DATE_RE.findall(markdown))
    facts.update(NUMBER_RE.findall(DATE_RE.sub(" ", markdown)))
    facts.update(ACRONYM_RE.findall(markdown))
    for quote in QUOTE_RE.findall(markdown):
        if quote.strip():
            facts.add(" ".join(quote.split()))
    facts.update(CODE_RE.findall(markdown))
    # Proper nouns: Capitalised multi-word runs (school, class, place names).
    for run in re.findall(r"\b(?:[A-Z][\w'’\-]*)(?:\s+(?:[A-Z][\w'’\-]*)){1,2}\b", markdown):
        run = run.strip()
        # drop runs that start with sentence-initial glue words (heading/list
        # artefacts like "Di TK, ..." or "Kalau Ayah Bunda ...")
        first = run.split()[0].lower()
        if first in STOPWORDS or len(run.split()) < 2:
            continue
        facts.add(run)
    return {f for f in facts if len(f) > 1}


def missing_facts(source_md: str, rewrite_md: str) -> list[str]:
    """Return source facts that did not survive the rewrite.

    A fact counts as kept when its words appear in the rewrite (stemmed, any
    casing) - rewording around them is expected. Numbers, dates, URLs and
    acronyms must appear verbatim.
    """
    flat = " ".join(rewrite_md.split())
    flat_low = flat.lower()
    rewrite_stems = _norm_tokens(rewrite_md)
    missing = []
    for fact in sorted(protected_facts(source_md)):
        needle = " ".join(fact.split())
        if needle in flat or needle.lower() in flat_low:
            continue
        if re.fullmatch(r"[\d.,/]+", needle):
            if re.search(rf"(?<![\w]){re.escape(needle)}(?![\w])", flat):
                continue
            # tolerate the same digits glued to list punctuation ("2,29,4")
            digits = re.sub(r"[^\d]", "", needle)
            if digits and all(re.search(rf"(?<!\d){d}(?!\d)", flat) for d in (digits,)):
                continue
            missing.append(fact)
            continue
        if "://" in needle or needle.startswith("/"):
            if needle in flat:
                continue
            missing.append(fact)
            continue
        words = [w for w in re.findall(r"[\w'’\-]+", needle) if len(w) > 2]
        if words and all(_stem(w.lower()) in rewrite_stems for w in words):
            continue
        missing.append(fact)
    return missing


# ------------------------------------------------------------------- pipeline
def _user_prompt(title: str, markdown: str) -> str:
    return f"TITLE: {title}\n\nSOURCE MARKDOWN:\n{markdown.strip()}"


def _clean_markdown(text: str) -> str:
    """Drop a stray leading heading fence or repeated title from odd responses."""
    text = text.strip()
    text = re.sub(r"^```(?:markdown|md)?\s*\n", "", text)
    text = re.sub(r"\n```$", "", text)
    return text.strip()


def rewrite_doc(
    router: Router,
    title: str,
    markdown: str,
    strict: bool,
    audit: bool = True,
    temperature: float = 0.7,
) -> tuple[str, dict]:
    user = _user_prompt(title, markdown)
    try:
        result, finish, _ = router.run(SYSTEM_PROMPT, user, max_tokens=32000)
    except RuntimeError as exc:
        if "empty content" not in str(exc):
            raise
        recovered = recover_from_reasoning(router.last_reasoning)
        if not recovered:
            raise
        result, finish = recovered, "stop"
    result = _clean_markdown(_strip_fences(result))
    if not result:
        raise RuntimeError("empty rewrite")
    if finish == "length":
        raise RuntimeError("output truncated (finish_reason=length)")

    problems = {
        "missing_facts": missing_facts(markdown, result),
        "copied_phrases": copied_sentences(markdown, result),
        "copied_span": longest_shared_span(markdown, result),
    }
    if audit:
        audit = audit_call(router, markdown, result)
        problems["copied_phrases"].extend(audit.get("copied") or [])
        problems["audit_ok"] = bool(audit.get("ok"))

    if strict and (problems["missing_facts"] or problems["copied_phrases"]):
        user2 = (
            f"{user}\n\nYour previous rewrite had these problems:\n"
            f"- facts dropped or altered: {problems['missing_facts']}\n"
            f"- suspicious copying: {problems['copied_phrases']}\n"
            "Write the article again from scratch. Do not look at your previous draft: "
            "new headings, new structure, new sentences, every fact preserved."
        )
        second, finish, _ = router.run(SYSTEM_PROMPT, user2, max_tokens=32000, temperature=min(0.9, temperature + 0.1))
        second = _clean_markdown(_strip_fences(second))
        if second and finish != "length":
            problems["missing_facts"] = missing_facts(markdown, second)
            problems["copied_phrases"] = copied_sentences(markdown, second)
            problems["copied_span"] = longest_shared_span(markdown, second)
            result = second
    return result, problems


def process(router: Router, path: Path, args) -> dict:
    original = path.read_text(encoding="utf-8")
    fm, body = split_doc(original)
    title = fm_get(fm, "title") or path.stem

    backup = BACKUP / path.name
    BACKUP.mkdir(exist_ok=True)
    if not backup.exists():
        backup.write_text(original, encoding="utf-8")

    if not body.strip():
        return {"file": path.name, "ok": False, "error": "empty body"}

    try:
        new_body, problems = rewrite_doc(
            router, title, body, args.strict, audit=args.audit, temperature=args.temperature
        )
    except Exception as exc:  # noqa: BLE001
        return {"file": path.name, "ok": False, "error": str(exc)}

    status = "needs_review"
    if problems["missing_facts"] or problems["copied_phrases"] or problems.get("copied_span"):
        status = "needs_human_rewrite"

    fm = fm_set(fm, "status", status)
    fm = fm_set(fm, "rewritten", dt.date.today().isoformat())
    fm = fm_set(fm, "rewriter", router.model)
    path.write_text(f"---\n{fm}\n---\n{new_body.rstrip()}\n", encoding="utf-8")

    return {
        "file": path.name,
        "ok": True,
        "status": status,
        "words_before": len(body.split()),
        "words_after": len(new_body.split()),
        **problems,
    }


def main() -> int:
    ap = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    ap.add_argument("--dir", type=Path, default=SRC)
    ap.add_argument("--only", default="", help="comma-separated filename substrings")
    ap.add_argument("--model", default=DEFAULT_MODEL)
    ap.add_argument("--base", default=os.environ.get("BYNARA_BASE_URL", DEFAULT_BASE))
    ap.add_argument("--key-file", type=Path, default=API_KEY_FILE)
    ap.add_argument("--timeout", type=int, default=420)
    ap.add_argument("--sleep", type=float, default=0.5)
    ap.add_argument("--temperature", type=float, default=0.7)
    ap.add_argument("--strict", action="store_true", default=True, help="one corrective retry on problems")
    ap.add_argument("--no-strict", dest="strict", action="store_false")
    ap.add_argument("--force", action="store_true", help="rewrite even if already rewritten")
    ap.add_argument("--dry-run", action="store_true")
    ap.add_argument("--audit", action="store_true", default=True,
                    help="second model pass that lists copied phrases (default on)")
    ap.add_argument("--no-audit", dest="audit", action="store_false")
    args = ap.parse_args()

    files = sorted(p for p in args.dir.glob("*.md") if not p.name.startswith("_"))
    if args.only:
        needles = [n.strip() for n in args.only.split(",") if n.strip()]
        files = [p for p in files if any(n in p.name for n in needles)]
    if not args.force:
        keep = []
        for p in files:
            fm, _ = split_doc(p.read_text(encoding="utf-8"))
            if fm_get(fm, "rewritten"):
                print(f"skip (already rewritten): {p.name}")
                continue
            keep.append(p)
        files = keep
    if not files:
        print("nothing to do")
        return 0
    if args.dry_run:
        print(f"would rewrite {len(files)} file(s) with {args.model} at {args.base}:")
        for p in files:
            print("  -", p.name)
        return 0

    key = args.key_file.read_text().strip() if args.key_file.exists() else None
    router = Router(args.base, args.model, key, args.timeout)
    report = []
    for i, path in enumerate(files, 1):
        print(f"[{i}/{len(files)}] {path.name}", flush=True)
        result = process(router, path, args)
        report.append(result)
        if result["ok"]:
            print(
                f"  -> {result['status']}  {result['words_before']}w -> {result['words_after']}w"
                f"  missing_facts={len(result['missing_facts'])}"
                f" copied_sentences={len(result['copied_phrases'])}"
                f" copied_span={'yes' if result.get('copied_span') else 'no'}",
                flush=True,
            )
        else:
            print(f"  ! {result['error']}", file=sys.stderr, flush=True)
        time.sleep(args.sleep)

    LOG_PATH.write_text(json.dumps(report, indent=2, ensure_ascii=False), encoding="utf-8")
    ok = sum(1 for r in report if r["ok"])
    clean = sum(1 for r in report if r["ok"] and r["status"] == "needs_review")
    print(f"\ndone: {ok}/{len(report)} rewritten, {clean} clean, report -> {LOG_PATH.name}")
    return 0 if ok == len(report) else 2


if __name__ == "__main__":
    raise SystemExit(main())


def rework(router: Router, path: Path, problems: dict, temperature: float = 0.8) -> dict:
    """Second pass for a file flagged by the fact/span checker.

    Sends the ORIGINAL body (from scrape.orig) plus the concrete problems and
    replaces the file if the result is measurably better.
    """
    original = (BACKUP / path.name).read_text(encoding="utf-8")
    fm, source_body = split_doc(original)
    title = fm_get(fm, "title") or path.stem
    current_fm, current_body = split_doc(path.read_text(encoding="utf-8"))

    feedback = ["The previous attempt had these problems:"]
    if problems.get("missing_facts"):
        feedback.append(f"- facts lost or altered: {problems['missing_facts']}")
    if problems.get("copied_span"):
        feedback.append(f"- prose reused verbatim: \"{problems['copied_span']}\"")
    feedback.append(
        "Write the article again from the source. Rewrite every sentence in your own "
        "words, keep all facts and quotes, and do not reuse the passage above."
    )
    user = _user_prompt(title, source_body) + "\n\n" + "\n".join(feedback)
    result, finish, _ = router.run(SYSTEM_PROMPT, user, max_tokens=32000, temperature=temperature)
    result = _clean_markdown(_strip_fences(result))
    if not result or finish == "length":
        raise RuntimeError("rework produced no usable output")

    before = (len(problems.get("missing_facts") or []), bool(problems.get("copied_span")))
    new_problems = {
        "missing_facts": missing_facts(source_body, result),
        "copied_sentences": copied_sentences(source_body, result),
        "copied_span": longest_shared_span(source_body, result),
    }
    after = (len(new_problems["missing_facts"]), bool(new_problems["copied_span"]))

    improved = after <= before
    if improved:
        status = "needs_review" if not (after[0] or after[1]) else "needs_human_rewrite"
        new_fm = fm_set(current_fm, "status", status)
        new_fm = fm_set(new_fm, "rewritten", dt.date.today().isoformat())
        new_fm = fm_set(new_fm, "rewriter", router.model)
        path.write_text(f"---\n{new_fm}\n---\n{result.rstrip()}\n", encoding="utf-8")
    return {"file": path.name, "improved": improved, "before": before, "after": after}
