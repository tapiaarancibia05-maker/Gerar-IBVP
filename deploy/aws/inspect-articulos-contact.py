#!/usr/bin/env python3
import re
import urllib.request

html = urllib.request.urlopen("http://127.0.0.1/articulos/", timeout=20).read().decode("utf-8", "replace")
for needle in ("Kacey Green", "Lorem ipsum", "Contáctenos", "Contactenos", "Teatro IPA", "Condell"):
    print(needle, "->", needle in html or needle.lower() in html.lower())
for m in re.finditer(r"Kacey Green|Lorem ipsum", html, re.I):
    chunk = html[max(0,m.start()-900):m.start()+400]
    ids = re.findall(r'data-brz-custom-id="([^"]+)"', chunk)
    print("\nmatch", m.group(0)[:30], "ids:", ids[-3:])
