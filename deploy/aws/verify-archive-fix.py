#!/usr/bin/env python3
import re
import urllib.request

for slug in ("sermones", "articulos"):
    html = urllib.request.urlopen(f"http://127.0.0.1/{slug}/", timeout=20).read().decode("utf-8", "replace")
    print(f"\n=== /{slug}/ ===")
    print("lorem:", bool(re.search(r"lorem ipsum|sed ut perspiciatis", html, re.I)))
    print("no-image:", "no-image.png" in html)
    print("Rodrigo:", "Rodrigo" in html)
    print("post cards:", html.count('class="brz-posts__item">'))
    print("archive version attr:", "data-ibvp-archive-posts-version" in html)
    decl = len(re.findall(r"declaracion-", html, re.I))
    print("declaracion mentions:", decl)
