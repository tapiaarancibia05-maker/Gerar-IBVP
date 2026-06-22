#!/usr/bin/env python3
import re
import urllib.request

BASE = "http://127.0.0.1"
PATHS = ["/", "/quienes-somos/", "/distintivos/", "/sermones/", "/articulos/"]

NEEDLES = [
    "IGLESIA BIBLICA VALPARAISO",
    "Otro sitio de WordPress",
    "2021-2024",
    "2021–2024",
    "Nivaro",
    "Valparaiso",
    "Valparaíso",
    "Biblica",
    "Biblico",
    "Quienes Somos",
    "Quiénes Somos",
    "En Que Creemos",
    "En Qué Creemos",
    "Lorem ipsum",
    "11:00",
    "11:40",
    "10:30",
    "Martes 19:40",
    "Domingos 11:40",
]

for path in PATHS:
    with urllib.request.urlopen(BASE + path, timeout=20) as r:
        h = r.read().decode("utf-8", "replace")
    print("PATH", path)
    for m in re.finditer(r'ibvp-header__link-label[^>]*>([^<]+)', h):
        print("  MENU:", m.group(1).strip())
    for n in NEEDLES:
        if n in h:
            print(" ", n)
    # sermon titles sample
    for m in re.finditer(r'brz-post-title[^>]*>([^<]{5,80})<', h):
        print("  SERMON:", m.group(1).strip()[:80])
    print()
