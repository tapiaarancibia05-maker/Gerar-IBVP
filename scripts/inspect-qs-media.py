#!/usr/bin/env python3
import re
import urllib.request

UA = {"User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0.0.0"}
html = urllib.request.urlopen(
    urllib.request.Request("https://iglesiabiblicadevalparaiso.org/quienes-somos/", headers=UA),
    timeout=60,
).read().decode("utf-8", "replace")
for pat in ["brizy_media", "12c7b709", "pastor-236", "oK_kf1_Rl2rp"]:
    print(pat, html.count(pat))
for m in re.findall(r"[^\"']*12c7b709[^\"']*", html):
    print("ref:", m[:150])
