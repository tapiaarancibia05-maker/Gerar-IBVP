#!/usr/bin/env python3
import re, urllib.request

def check(slug):
    h = urllib.request.urlopen(f"http://127.0.0.1/{slug}/", timeout=20).read().decode("utf-8", "replace")
    print(f"\n=== {slug} ===")
    print("version", re.search(r'data-ibvp-archive-posts-version="(\d+)"', h) or re.search(r'data-ibvp-distintivos-posts-version="(\d+)"', h))
    print("distintivos-list on articulos", 'data-ibvp-archive-list="articulos" data-ibvp-archive-posts-version' in h and 'data-ibvp-distintivos-list="1"' in h.split('articulos')[1][:500] if slug=='articulos' else 'n/a')
    print("Rodrigo", "Rodrigo" in h)
    parts = h.split('<div class="brz-posts__item">')
    if len(parts) > 1:
        item = parts[1]
        # check content column follows image column inside row--inner
        row_pos = item.find('brz-row--inner')
        m9 = item.find('m9E8Jrc9mck0') if slug == 'articulos' else item.find('vn66C67TnOam')
        row_end = item.find('</div>', row_pos)
        between = item[row_pos:m9+50] if row_pos != -1 and m9 != -1 else ''
        print('content after row--inner', 'brz-row--inner' in between and between.find('brz-row--inner') < between.find('m9E8' if slug=='articulos' else 'vn66'))
        extra_div = re.search(r'data-brz-custom-id="xYlXbZOIGd3D"[\s\S]{0,1200}</div>\s*</div>\s*</div>\s*<div class="brz-columns', item) is not None if slug=='articulos' else re.search(r'data-brz-custom-id="qS73EDNRQfpU"[\s\S]{0,1200}</div>\s*</div>\s*</div>\s*<div class="brz-columns', item) is not None
        print('still has extra div before content col', extra_div)
    pag = h.find('<div class="brz-posts__pagination">')
    print('pagination', pag != -1)

for s in ('articulos','distintivos'):
    check(s)
