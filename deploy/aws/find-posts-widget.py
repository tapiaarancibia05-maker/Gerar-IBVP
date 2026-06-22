#!/usr/bin/env python3
import re
import urllib.request

for slug in ("sermones", "articulos"):
    html = urllib.request.urlopen(f"http://127.0.0.1/{slug}/", timeout=20).read().decode("utf-8", "replace")
    print(f"\n{slug}")
    for m in re.finditer(r'class="brz-posts ', html):
        print(html[m.start():m.start()+350])
        break
    print("items", html.count('class="brz-posts__item">'))
