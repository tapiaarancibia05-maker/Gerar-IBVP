#!/usr/bin/env python3
import re
import urllib.request

def dump_posts(slug):
    h = urllib.request.urlopen(f"http://127.0.0.1/{slug}/", timeout=20).read().decode("utf-8", "replace")
    marker = 'data-ibvp-archive-list' if slug == 'articulos' else 'data-ibvp-distintivos-list="1"'
    if slug == 'distintivos':
        pos = h.find('data-ibvp-distintivos-list="1"')
    else:
        pos = h.find('data-ibvp-archive-list="articulos"')
    if pos == -1:
        print(slug, 'marker not found')
        return
    start = h.rfind('<div class="brz-posts', 0, pos)
    print(f"\n=== {slug} posts at {start} ===")
    chunk = h[start:pos+22000]
    print("items:", chunk.count('brz-posts__item'))
    pag = chunk.find('<div class="brz-posts__pagination">')
    print("pagination at:", pag)
    if pag != -1:
        print(chunk[pag:pag+900])
    # structure: find gaps - item closings
    items = [m.start() for m in re.finditer(r'<div class="brz-posts__item">', chunk)]
    print("item positions:", items)
    for i, p in enumerate(items[:3]):
        snippet = chunk[p:p+500]
        print(f"item{i+1} start:", snippet[:200].replace('\n',' '))

for slug in ('articulos', 'distintivos'):
    dump_posts(slug)
