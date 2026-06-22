#!/usr/bin/env python3
import re
import urllib.request

for slug in ("articulos", "distintivos"):
    html = urllib.request.urlopen(f"http://127.0.0.1/{slug}/", timeout=20).read().decode("utf-8", "replace")
    print(f"\n=== {slug} ===")
    print("Rodrigo:", "Rodrigo" in html)
    part = html.split('<div class="brz-posts__item">')
    if len(part) < 2:
        print("no items")
        continue
    card = part[1][:6000]
    for label in ("brz-posts__title", "brz-posts__meta", "brz-posts__excerpt", "avatar", "kZfj0IzVLIEe", "nIeuBT6ZfrQV", "yUq2ccZhYjqO"):
        print(f"  {label}:", label in card)
    ids = re.findall(r'data-brz-custom-id="([^"]+)"', card)
    print("  ids:", ids[:12])
