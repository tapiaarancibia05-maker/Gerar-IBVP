#!/usr/bin/env python3
import re
import urllib.request

for slug in ("sermones", "articulos"):
    html = urllib.request.urlopen(f"http://127.0.0.1/{slug}/", timeout=20).read().decode("utf-8", "replace")
    print(f"\n{slug}")
    for h in ("Sermones", "Articulos", "Artículos", "Últimos Sermones", "Últimos Artículos"):
        print(f"  {h}:", h in html)
    m = re.search(r'<div class="brz-posts[^>]+>', html)
    if m:
        print(" posts widget:", m.group(0)[:250])
