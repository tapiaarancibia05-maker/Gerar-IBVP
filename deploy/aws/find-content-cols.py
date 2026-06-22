#!/usr/bin/env python3
import re, urllib.request

configs = [
    ('cGZTgCIqckLM', 'qS73EDNRQfpU'),
    ('pJFCimUUmZgk', 'b8ZGZ6lv43qI'),
    ('tdU8tPgamQsv', 'nC2t9RK4lWJQ'),
]

h = urllib.request.urlopen('http://127.0.0.1/distintivos/', timeout=20).read().decode('utf-8', 'replace')

for posts_id, feat in configs:
    pos = h.find(f'data-brz-custom-id="{posts_id}"')
    if pos == -1:
        print(posts_id, 'not found')
        continue
    chunk = h[pos:pos+80000]
    item = chunk.split('<div class="brz-posts__item">')
    if len(item) < 2:
        print(posts_id, 'no items')
        continue
    first = item[1].split('<div class="brz-posts__item">')[0]
    m = re.search(rf'{re.escape(feat)}[\s\S]{{0,2000}}?(data-brz-custom-id="([^"]+)"[^>]*>\s*<div class="brz-column__items)', first)
    if m:
        print(posts_id, 'content_col', m.group(1))
    else:
        cols = re.findall(r'data-brz-custom-id="([^"]+)"[^>]*>\s*<div class="brz-column__items', first)
        print(posts_id, 'cols', cols[:6])
