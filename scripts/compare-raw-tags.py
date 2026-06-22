#!/usr/bin/env python3
import re
import urllib.request

UA = {"User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0.0.0"}
for base, label in [("http://98.93.93.128", "lab"), ("https://iglesiabiblicadevalparaiso.org", "prod")]:
    print(label)
    for path in ["/", "/quienes-somos/", "/distintivos/", "/articulos/", "/sermones/"]:
        html = urllib.request.urlopen(
            urllib.request.Request(base + path, headers=UA), timeout=60
        ).read().decode("utf-8", "replace")
        print(f"  {path} tags={len(re.findall(r'\\{\\{brizy_dc_', html))}")
