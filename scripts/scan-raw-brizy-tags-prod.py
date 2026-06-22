#!/usr/bin/env python3
import re
import urllib.request

UA = {"User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0.0.0"}
PATHS = ["/", "/quienes-somos/", "/distintivos/", "/articulos/", "/sermones/"]
for path in PATHS:
    html = urllib.request.urlopen(
        urllib.request.Request("https://iglesiabiblicadevalparaiso.org" + path, headers=UA),
        timeout=60,
    ).read().decode("utf-8", "replace")
    tags = re.findall(r"\{\{brizy_dc_[^}]+\}\}", html)
    print(path, "raw_tags", len(tags))
    if tags:
        print("  sample:", tags[0][:80])
