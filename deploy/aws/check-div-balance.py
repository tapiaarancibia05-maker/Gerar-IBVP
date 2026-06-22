#!/usr/bin/env python3
import re
import urllib.request

def balance(snippet, label):
    opens = len(re.findall(r'<div\b', snippet))
    closes = snippet.count('</div>')
    print(f"{label}: opens={opens} closes={closes} delta={opens-closes}")

def check(slug):
    h = urllib.request.urlopen(f"http://127.0.0.1/{slug}/", timeout=20).read().decode("utf-8", "replace")
    parts = h.split('<div class="brz-posts__item">')
    print(f"\n=== {slug} items={len(parts)-1} ===")
    for i in range(1, min(4, len(parts))):
        item = parts[i]
        end = item.find('<div class="brz-posts__item">')
        if end == -1:
            end = item.find('<div class="brz-posts__pagination">')
        if end == -1:
            end = len(item)
        chunk = '<div class="brz-posts__item">' + item[:end]
        balance(chunk, f"item{i}")

for slug in ('articulos', 'distintivos'):
    check(slug)
