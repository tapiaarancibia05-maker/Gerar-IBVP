#!/usr/bin/env python3
import re
import urllib.request

html = urllib.request.urlopen("http://127.0.0.1/articulos/", timeout=20).read().decode("utf-8", "replace")
parts = html.split('<div class="brz-posts__item">')
print("items", len(parts)-1)
for part in parts[1:3]:
    href = re.search(r'href="([^"]+)"', part)
    text = re.sub(r'<[^>]+>', ' ', part[:800])
    print("href", href.group(1) if href else None)
    print("text", " ".join(text.split())[:120])
