#!/usr/bin/env python3
import re
import urllib.request

UA = {"User-Agent": "Mozilla/5.0 Chrome/120"}
html = urllib.request.urlopen(
    urllib.request.Request("https://iglesiabiblicadevalparaiso.org/quienes-somos/", headers=UA),
    timeout=60,
).read().decode("utf-8", "replace")
for pat in [r"12c7b709[^\s\"'<>]+", r"quienes-somos/[^\s\"'<>]+\.(?:jpg|png|webp)"]:
    hits = sorted(set(re.findall(pat, html, re.I)))
    if hits:
        print(pat, "->", len(hits))
        for h in hits[:10]:
            print(" ", h)
