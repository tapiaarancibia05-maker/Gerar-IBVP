#!/usr/bin/env python3
import re
import urllib.request

for slug in ("sermones", "articulos"):
    html = urllib.request.urlopen(f"http://127.0.0.1/{slug}/", timeout=20).read().decode("utf-8", "replace")
    print(f"\n=== /{slug}/ ===")
    print("lorem:", "lorem ipsum" in html.lower())
    print("no-image:", "no-image.png" in html)
    print("Rodrigo:", "Rodrigo" in html)
    # hero block ids near lorem
    for m in re.finditer(r"lorem ipsum.{0,200}", html, re.I):
        chunk = html[max(0,m.start()-400):m.end()+200]
        ids = re.findall(r'data-brz-custom-id="([^"]+)"', chunk)
        print(" lorem near ids:", ids[-5:])
    # post loop ids
    loops = re.findall(r'data-brz-custom-id="([^"]+)"[^>]*class="[^"]*brz-posts', html)
    print(" post loop ids:", loops[:5])
    # all custom ids with posts
    for m in re.finditer(r'data-brz-custom-id="([^"]+)"[^>]*brz-posts', html):
        print(" posts widget:", m.group(1))
    # featured img / author ids in first card area
    card = html.find("brz-posts")
    if card >= 0:
        snippet = html[card:card+8000]
        for label in ("featured", "avatar", "author", "no-image", "brz-posts__item"):
            if label in snippet.lower():
                pass
        ids = re.findall(r'data-brz-custom-id="([A-Za-z0-9_]+)"', snippet)
        print(" card area ids (first 15):", ids[:15])
