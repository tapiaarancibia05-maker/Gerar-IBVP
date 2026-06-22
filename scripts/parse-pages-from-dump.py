#!/usr/bin/env python3
"""Parse mysqldump and list WordPress pages (post_type=page)."""
import re
import sys
from pathlib import Path

DUMP = Path(__file__).resolve().parents[1] / "backups" / "lab-gerar_wp-2026-06-17.sql"
if len(sys.argv) > 1:
    DUMP = Path(sys.argv[1])

text = DUMP.read_text(encoding="utf-8", errors="replace")
# Rows in dump: (ID, author, date, date_gmt, content, title, excerpt, status, ..., name, ..., type, ...)
pages = []
for m in re.finditer(
    r"\((\d+),\d+,'[^']*','[^']*','(?:''|[^'])*','(?:''|[^'])*','(?:''|[^'])*','([^']+)'.*?'([^']+)','(?:''|[^'])*','page'",
    text,
):
    pid, status, slug = m.group(1), m.group(2), m.group(3)
    pages.append((int(pid), slug, status))

# fallback: simpler scan for post_type page lines
if not pages:
    for line in text.splitlines():
        if ",'page'," not in line and ",'page'" not in line:
            continue
        if not line.strip().startswith("("):
            continue
        parts = line.split(",")
        # fragile; skip

# Get titles from separate pattern near page rows
titles = {}
for m in re.finditer(
    r"\((\d+),\d+,'[^']*','[^']*',(?:'(?:''|[^'])*'|NULL),(?:'(?:''|[^'])*'|NULL),'(?:''|[^'])*','(publish|draft|private|trash|pending|future)','[^']*','[^']*','[^']*','[^']*','([^']+)'",
    text,
):
    titles[int(m.group(1))] = (m.group(2), m.group(3))

# Better approach: extract from ibv_posts INSERT blocks
pages = []
block = ""
in_posts = False
for line in text.splitlines():
    if line.startswith("INSERT INTO `ibv_posts`"):
        in_posts = True
        block = line
        continue
    if in_posts:
        block += "\n" + line
        if line.rstrip().endswith(";"):
            in_posts = False
            for row in re.findall(r"\((\d+),(\d+),'([^']*(?:''[^']*)*)','([^']*)',", block):
                pass
            # split rows by ),( is hard due to escaped quotes
            block = ""

# Use mysql on windows if available? Use regex on known page IDs from REST + grep

front = {}
for m in re.finditer(
    r"\((\d+),'(show_on_front|page_on_front|page_for_posts)','([^']*)'\)",
    text,
):
    front[m.group(2)] = m.group(3)

print("=== FRONT PAGE SETTINGS (from dump) ===")
for k in ("show_on_front", "page_on_front", "page_for_posts"):
    print(f"  {k}: {front.get(k, '?')}")

# Count by scanning tuples ending with ,'page',0) pattern
page_rows = []
pat = re.compile(
    r"\((\d+),\d+,'[^']*','[^']*',.*?,'([^']+)','(?:''|[^'])*','(?:''|[^'])*','([^']+)','(?:''|[^'])*','(?:''|[^'])*','(?:''|[^'])*','([^']+)',.*?'page',",
    re.DOTALL,
)
for m in pat.finditer(text):
    page_rows.append({
        "id": int(m.group(1)),
        "title": m.group(2).replace("''", "'"),
        "status": m.group(3),
        "slug": m.group(4),
    })

if not page_rows:
    # grep IDs we know + manual
    sys.exit("parse failed")

from collections import Counter
c = Counter(p["status"] for p in page_rows)
print("\n=== PAGES BY STATUS (dump lab = copia produccion 2026-06-17) ===")
for st, n in sorted(c.items()):
    print(f"  {st}: {n}")
print(f"  TOTAL: {len(page_rows)}")

print("\n=== ALL PAGES ===")
for p in sorted(page_rows, key=lambda x: x["id"]):
    mark = " [HOME/INDEX]" if front.get("page_on_front") == str(p["id"]) else ""
    print(f"  {p['id']:5}  {p['status']:10}  /{p['slug']}/  {p['title'][:60]}{mark}")
