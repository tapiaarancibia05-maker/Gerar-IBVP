#!/usr/bin/env python3
import re
import urllib.request

UA = {"User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0.0.0"}
for base, label in [
    ("https://iglesiabiblicadevalparaiso.org", "prod"),
    ("http://98.93.93.128", "lab"),
]:
    html = urllib.request.urlopen(
        urllib.request.Request(base + "/quienes-somos/", headers=UA), timeout=60
    ).read().decode("utf-8", "replace")
    m = re.search(
        r'data-brz-custom-id="oK_kf1_Rl2rp".{0,4000}?<\/div>\s*<\/div>\s*<\/div>',
        html,
        re.S,
    )
    snippet = m.group(0) if m else "not found"
    print(f"\n=== {label} ===")
    print(snippet[:2500])
