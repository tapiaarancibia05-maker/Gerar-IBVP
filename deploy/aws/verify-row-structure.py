#!/usr/bin/env python3
import re, urllib.request

for slug, img, content in [
    ('articulos', 'xYlXbZOIGd3D', 'm9E8Jrc9mck0'),
    ('distintivos', 'qS73EDNRQfpU', 'vn66C67TnOam'),
]:
    h = urllib.request.urlopen(f'http://127.0.0.1/{slug}/', timeout=20).read().decode('utf-8','replace')
    item = h.split('<div class="brz-posts__item">')[1].split('<div class="brz-posts__item">')[0]
    row = re.search(r'(<div class="brz-row brz-row--inner[\s\S]*?</div>\s*</div>)', item)
    if not row:
        print(slug, 'no row')
        continue
    chunk = row.group(1)
    print(slug, 'img', img in chunk, 'content', content in chunk, 'cols in row', chunk.count('brz-columns'))
    gap = re.search(rf'{re.escape(img)}[\s\S]{{0,2500}}?{re.escape(content)}', item)
    if gap:
        tail = gap.group(0)[-120:]
        print('  gap tail:', tail.replace('\n',' '))
