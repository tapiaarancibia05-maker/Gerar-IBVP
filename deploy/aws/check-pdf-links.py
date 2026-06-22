#!/usr/bin/env python3
import re
import urllib.request

pages = [
    "el-catolicismo-romano",
    "la-declaracion-sobre-la-justicia-social-y-el-evangelio",
    "declaracion-ligonier-sobre-cristologia",
]
for slug in pages:
    h = urllib.request.urlopen(f"http://127.0.0.1/{slug}/", timeout=20).read().decode("utf-8", "replace")
    pdfs = re.findall(r'href="([^"]+\.pdf[^"]*)"', h, re.I)
    print(f"\n{slug}:")
    for u in pdfs[:3]:
        url = u if u.startswith("http") else "http://127.0.0.1" + (u if u.startswith("/") else "/" + u)
        try:
            r = urllib.request.urlopen(url, timeout=10)
            print(f"  OK {r.status} {url[-60:]}")
        except Exception as e:
            print(f"  FAIL {url[-80:]} -> {e}")
