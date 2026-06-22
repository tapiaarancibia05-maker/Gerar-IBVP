#!/usr/bin/env python3
import urllib.request

for slug in ("articulos", "distintivos"):
    h = urllib.request.urlopen(f"http://127.0.0.1/{slug}/", timeout=20).read().decode("utf-8", "replace")
    print(f"=== {slug} ===")
    pos = 0
    n = 0
    while True:
        i = h.find("Rodrigo", pos)
        if i == -1:
            break
        n += 1
        ctx = h[max(0, i - 200):i + 200].replace("\n", " ")
        print(f"  hit {n}:", ctx[:350])
        pos = i + 7
    if n == 0:
        print("  no Rodrigo")
