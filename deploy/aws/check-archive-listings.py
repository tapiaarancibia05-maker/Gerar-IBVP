#!/usr/bin/env python3
import re
import urllib.request

for slug in ("articulos", "sermones"):
    html = urllib.request.urlopen(f"http://127.0.0.1/{slug}/", timeout=20).read().decode("utf-8", "replace")
    print(f"\n=== /{slug}/ ===")
    print("size", len(html))
    print("post items", html.count('<div class="brz-posts__item">'))
    print("ibvp-archive", "data-ibvp-archive" in html)
    print("youtube grid", "ibvp-sermon-grid" in html or "ibvp-article-grid" in html)
    for label in ("Reuniones", "Últimos", "brz-posts__pagination", "no-image"):
        print(f"  {label}:", label in html)
