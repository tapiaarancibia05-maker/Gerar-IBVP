#!/usr/bin/env python3
import re
import urllib.request

html = urllib.request.urlopen("http://127.0.0.1/articulos/", timeout=20).read().decode("utf-8", "replace")
for m in re.finditer(r'lorem ipsum', html, re.I):
    chunk = html[max(0,m.start()-600):m.start()+200]
    ids = re.findall(r'data-brz-custom-id="([^"]+)"', chunk)
    print("pos", m.start(), "ids", ids[-2:])
