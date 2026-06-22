#!/usr/bin/env python3
import re
import urllib.request

html = urllib.request.urlopen("http://127.0.0.1/articulos/", timeout=20).read().decode("utf-8", "replace")
for title in (">Articulos<", ">Artículos<", ">Articulos</"):
    pos = html.find(title)
    if pos >= 0:
        print("title at", pos)
        chunk = html[pos:pos+8000]
        for m in re.finditer(r'data-brz-custom-id="([^"]+)"', chunk):
            cid = m.group(1)
            sub = chunk[m.start():m.start()+1200]
            if re.search(r'lorem|perspiciatis', sub, re.I):
                print(" LORM id", cid)
                print(sub[:400])
        break
