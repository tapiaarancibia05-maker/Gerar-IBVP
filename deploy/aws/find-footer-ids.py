#!/usr/bin/env python3
import re
import urllib.request

for slug in ("sermones", "articulos"):
    html = urllib.request.urlopen(f"http://127.0.0.1/{slug}/", timeout=20).read().decode("utf-8", "replace")
    print(f"\n{slug}")
    for m in re.finditer(r'data-brz-custom-id="([^"]+)"[^>]*class="[^"]*brz-map', html):
        print(" map", m.group(1))
    for m in re.finditer(r'class="brz-map[^"]*"[^>]*data-brz-custom-id="([^"]+)"', html):
        print(" map2", m.group(1))
    if "Teatro IPA" in html:
        pos = html.find("Teatro IPA")
        ids = re.findall(r'data-brz-custom-id="([^"]+)"', html[max(0,pos-800):pos+200])
        print(" address ids", ids[-2:])
    if "lorem" in html.lower():
        print(" lorem=yes")
    else:
        print(" lorem=no")
