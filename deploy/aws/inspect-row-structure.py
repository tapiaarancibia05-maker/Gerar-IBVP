#!/usr/bin/env python3
import re, urllib.request
h = urllib.request.urlopen("http://127.0.0.1/articulos/", timeout=20).read().decode("utf-8", "replace")
parts = h.split('<div class="brz-posts__item">')
item = parts[1][:4000]
print(item)
print('---ids---')
print(re.findall(r'data-brz-custom-id="([^"]+)"', item))
