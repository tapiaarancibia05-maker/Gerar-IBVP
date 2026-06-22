#!/usr/bin/env python3
import re
import urllib.request

for path in ["/", "/home/", "/quienes-somos/", "/distintivos/"]:
    html = urllib.request.urlopen("http://127.0.0.1" + path, timeout=20).read().decode("utf-8", "replace")
    print(f"\n=== {path} ===")
    print("  menciones 'sermones' en HTML:", len(re.findall(r"sermones", html, re.I)))
    print("  menciones 'articulos/artículos' en HTML:", len(re.findall(r"articulos|artículos", html, re.I)))
    for m in re.findall(r'href=["\']([^"\']+)["\']', html, re.I):
        if re.search(r"sermon|articul", m, re.I):
            print("  href:", m[:100])
