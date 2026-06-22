#!/usr/bin/env python3
"""Lista paginas WordPress desde dump SQL del lab (copia produccion)."""
import re
from collections import Counter
from pathlib import Path

DUMP = Path(__file__).resolve().parents[1] / "backups" / "lab-gerar_wp-2026-06-17.sql"
text = DUMP.read_text(encoding="utf-8", errors="replace")

front = {}
for key in ("show_on_front", "page_on_front", "page_for_posts"):
    m = re.search(rf"\(\d+,'{key}','([^']*)'\)", text)
    if m:
        front[key] = m.group(1)

# Each post row in mysqldump: ends with ,post_type,post_mime_type,comment_count)
# Match rows where post_type is page (field before mime type, usually empty string)
page_re = re.compile(
    r"\((\d+),\d+,'[^']*','[^']*',.*?'([^']+)','(?:''|[^'])*','(?:''|[^'])*','([^']+)','(?:''|[^'])*','(?:''|[^'])*','([^']+)',.*?'page','',(\d+)\)",
    re.DOTALL,
)

pages = []
for m in page_re.finditer(text):
    pages.append({
        "id": int(m.group(1)),
        "title": m.group(2).replace("''", "'"),
        "status": m.group(3),
        "slug": m.group(4),
    })

if not pages:
    # Fallback: lines containing slug-like page names + status publish/draft
    for slug in ("home", "quienes-somos", "distintivos", "sermones", "articulos"):
        if f"'{slug}'" in text or f",'{slug}'," in text:
            pass
    raise SystemExit("No se pudieron parsear paginas del dump")

counts = Counter(p["status"] for p in pages)
print("FUENTE: backups/lab-gerar_wp-2026-06-17.sql (sincronizado desde HostGator)")
print()
print("CONFIGURACION INICIO (index):")
print(f"  show_on_front = {front.get('show_on_front', '?')}")
print(f"  page_on_front = {front.get('page_on_front', '?')} (pagina estatica Home)")
print(f"  page_for_posts = {front.get('page_for_posts', '?')}")
print()
print("CANTIDAD POR ESTADO:")
for st in sorted(counts):
    print(f"  {st}: {counts[st]}")
print(f"  TOTAL paginas (post_type=page): {len(pages)}")
print()
print("LISTADO:")
for p in sorted(pages, key=lambda x: x["id"]):
    note = ""
    if front.get("page_on_front") == str(p["id"]):
        note = "  <- INDEX / HOME"
    print(f"  ID {p['id']:5}  [{p['status']:8}]  /{p['slug']}/  {p['title'][:70]}{note}")
