#!/usr/bin/env python3
import re
import urllib.request

UA = {"User-Agent": "Mozilla/5.0 Chrome/120"}
for path in ["/", "/quienes-somos/"]:
    url = "https://iglesiabiblicadevalparaiso.org" + path
    html = urllib.request.urlopen(urllib.request.Request(url, headers=UA), timeout=60).read().decode(
        "utf-8", "replace"
    )
    imgs = re.findall(r"/wp-content/uploads/[^\s\"'<>]+", html)
    imgs += re.findall(r"quienes-somos/[^\s\"'<>]+\.(?:jpg|png|webp)", html)
    print(f"\n{path} image refs:")
    for u in sorted(set(imgs)):
        if "reunion" in u or "oracion" in u or "wp-" in u or "12c7b709" in u:
            print(" ", u)
