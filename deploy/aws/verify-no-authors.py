#!/usr/bin/env python3
import re
import urllib.request

h = urllib.request.urlopen("http://127.0.0.1/", timeout=30).read().decode("utf-8", "replace")
for m in re.finditer(r".{0,40}Rodrigo.{0,40}", h):
    print(m.group(0).replace("\n", " ")[:120])

print("\n--- article cards ---")
for m in re.finditer(r'<article class="ibvp-article-card">.*?</article>', h, re.S):
    card = m.group(0)
    print("rodrigo in card:", "Rodrigo" in card)
    print("has title:", "ibvp-article-card__title" in card)
