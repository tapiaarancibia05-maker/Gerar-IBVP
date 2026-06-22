#!/usr/bin/env python3
import re
import urllib.request

html = urllib.request.urlopen("http://127.0.0.1/articulos/", timeout=20).read().decode("utf-8", "replace")
candidates = ['vPd7QmEE02k9', 'sqiWtA5tcvqG', 'aLy8vg_JVdao', 'ggHaisOOnLgb', 'lwFCi0_PJj2u', 'qlf15zUHlF8M']
for cid in candidates:
    m = re.search(r'data-brz-custom-id="' + cid + r'"[\s\S]{0,800}', html)
    if m:
        text = re.sub(r'<[^>]+>', ' ', m.group(0))
        text = ' '.join(text.split())[:120]
        print(cid, "->", text)
