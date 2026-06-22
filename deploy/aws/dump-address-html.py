#!/usr/bin/env python3
import re
import urllib.request

html = urllib.request.urlopen("http://127.0.0.1/articulos/", timeout=20).read().decode("utf-8", "replace")
for cid in ["ul1blCfAG1qL", "vPd7QmEE02k9", "ggHaisOOnLgb"]:
    m = re.search(r'(<div class="brz-rich-text[^"]*"[^>]*data-brz-custom-id="' + cid + r'"[^>]*>[\s\S]{0,1500})', html)
    if m:
        print(f"\n=== {cid} ===\n")
        print(m.group(1)[:1200])
