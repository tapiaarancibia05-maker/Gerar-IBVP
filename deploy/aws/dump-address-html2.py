#!/usr/bin/env python3
import re
import urllib.request

html = urllib.request.urlopen("http://127.0.0.1/articulos/", timeout=20).read().decode("utf-8", "replace")
for cid in ["vPd7QmEE02k9", "ggHaisOOnLgb"]:
    idx = html.find(f'data-brz-custom-id="{cid}"')
    print(f"\n=== {cid} at {idx} ===")
    print(html[idx:idx+900])
