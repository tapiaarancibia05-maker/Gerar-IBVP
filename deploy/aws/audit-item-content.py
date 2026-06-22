#!/usr/bin/env python3
import re, urllib.request
h = urllib.request.urlopen('http://127.0.0.1/distintivos/', timeout=20).read().decode('utf-8','replace')
parts = h.split('<div class="brz-posts__item">')
for i in range(1, min(4, len(parts))):
    item = parts[i].split('<div class="brz-posts__item">')[0]
    print(f'=== item {i} ===')
    print('vn66', 'vn66C67TnOam' in item)
    print('tjob', 'tjob3zHqOh8_' in item)
    print('pagination', 'brz-posts__pagination' in item)
    print('nested items', item.count('brz-posts__item'))
    # row inner children count approx
    m = re.search(r'brz-row--inner[^>]*>([\s\S]{0,5000})', item)
    if m:
        inner = m.group(1)
        print('columns in inner', inner.count('brz-columns'))
        print('link in inner', 'brz-link-container' in inner[:3000])
