#!/usr/bin/env python3
import re
import urllib.request

for slug in ("sermones", "articulos"):
    html = urllib.request.urlopen(f"http://127.0.0.1/{slug}/", timeout=20).read().decode("utf-8", "replace")
    print(f"\n{slug}")
    for m in re.finditer(r'<div class="brz-posts[^"]*"[^>]*data-brz-custom-id="([^"]+)"', html):
        print(" posts widget:", m.group(1))
    for m in re.finditer(r'data-brz-custom-id="([^"]+)"[^>]*class="[^"]*brz-image', html):
        pass
    imgs = re.findall(r'<div class="brz-image[^"]*" data-brz-custom-id="([^"]+)"', html)
    print(" image ids sample:", imgs[:3])
    # author blocks near rodrigo
    if "Rodrigo" in html:
        pos = html.find("Rodrigo")
        ids = re.findall(r'data-brz-custom-id="([^"]+)"', html[max(0,pos-1000):pos+200])
        print(" rodrigo area ids:", ids[-4:])
