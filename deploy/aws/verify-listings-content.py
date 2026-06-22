#!/usr/bin/env python3
import re
import urllib.request

for slug in ("articulos", "sermones"):
    html = urllib.request.urlopen(f"http://127.0.0.1/{slug}/", timeout=20).read().decode("utf-8", "replace")
    print(f"\n=== {slug} ===")
    if slug == "sermones":
        cards = html.count("ibvp-sermon-card")
        print("youtube cards", cards)
        for m in re.finditer(r'ibvp-sermon-card__title">([^<]+)', html):
            print(" ", m.group(1)[:60])
            if m.start() > 0:
                break
        titles = re.findall(r'ibvp-sermon-card__title">([^<]+)', html)
        print("total sermon titles", len(titles))
    else:
        titles = re.findall(r'class="brz-posts__title[^"]*"[^>]*>\s*<a[^>]*>([^<]+)', html)
        if not titles:
            titles = re.findall(r'brz-posts__title[^>]*>([^<]+)<', html)
        print("post cards", len(titles))
        for t in titles[:5]:
            print(" ", t.strip()[:55])
