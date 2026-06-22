#!/usr/bin/env python3
import re
import urllib.request

html = urllib.request.urlopen("http://127.0.0.1/sermones/", timeout=20).read().decode("utf-8", "replace")
for pat in [r'class="brz-posts__item"', r'brz-posts__item', r'declaracion-doctrinal']:
    print(pat, len(re.findall(pat, html)))
m = re.search(r'.{0,40}brz-posts__item.{0,40}', html)
print("sample:", m.group(0) if m else "none")
# posts widget div
m2 = re.search(r'<div class="brz-posts[^>]+>', html)
print("widget:", m2.group(0)[:200] if m2 else "none")
