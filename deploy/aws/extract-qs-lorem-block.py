#!/usr/bin/env python3
import re
import urllib.request

h = urllib.request.urlopen("http://127.0.0.1/quienes-somos/", timeout=20).read().decode("utf-8", "replace")

idx = h.find("Sed ut perspiciatis")
print("IDX", idx)
print(h[idx-800:idx+400])

# find rich-text id before lorem
for m in re.finditer(r'data-brz-custom-id="([^"]+)"', h[:idx+50]):
    last = m.group(1)
print("LAST_ID_BEFORE_LOREM", last)

# all rich-text blocks in hero section g4MrJoi9IYlL
hero_start = h.find('data-brz-custom-id="g4MrJoi9IYlL"')
hero_end = h.find('data-brz-custom-id="gFwhEAm64HJR"', hero_start)
hero = h[hero_start:hero_end]
for m in re.finditer(r'data-brz-custom-id="([^"]+)"[^>]*>[\s\S]{0,500}?(?:Sed ut|Quienes Somos|Lorem)', hero):
    print("HERO_BLOCK", m.group(1))

for m in re.finditer(r'<div class="brz-rich-text[^"]*"[^>]*data-brz-custom-id="([^"]+)"[^>]*>[\s\S]*?</div>\s*</div>', hero):
    block_id = m.group(1)
    text = re.sub(r'<[^>]+>', ' ', m.group(0))
    text = ' '.join(text.split())[:120]
    print(f"RT {block_id}: {text}")
