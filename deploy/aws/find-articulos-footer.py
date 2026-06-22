#!/usr/bin/env python3
import re
import urllib.request

html = urllib.request.urlopen("http://127.0.0.1/articulos/", timeout=20).read().decode("utf-8", "replace")
for label in ("CONTACTAR", "Contactar", "Ubicación", "Condell"):
    pos = html.find(label)
    if pos >= 0:
        ids = re.findall(r'data-brz-custom-id="([^"]+)"', html[max(0,pos-1200):pos+1200])
        print(label, "ids", ids)
