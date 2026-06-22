#!/usr/bin/env python3
import re
import urllib.request

html = urllib.request.urlopen("http://127.0.0.1/articulos/", timeout=20).read().decode("utf-8", "replace")
pos = html.lower().find("lorem ipsum")
chunk = html[max(0,pos-1500):pos+500]
ids = re.findall(r'data-brz-custom-id="([^"]+)"', chunk)
print("ids:", ids)
print(chunk[:800])
