#!/usr/bin/env python3
import re, urllib.request

def close_at(content, start):
    depth = 0
    i = start
    while i < len(content):
        if content.startswith('<div', i):
            depth += 1
            i += 4
            continue
        if content.startswith('</div>', i):
            depth -= 1
            i += 6
            if depth == 0:
                return i
            continue
        i += 1
    return None

h = urllib.request.urlopen('http://127.0.0.1/distintivos/', timeout=20).read().decode('utf-8','replace')
print('items', h.count('brz-posts__item'))
print('version', re.search(r'data-ibvp-distintivos-posts-version="(\d+)"', h))
print('pagination', 'brz-posts__pagination' in h)

# posts widget bounds
pos = h.find('data-brz-custom-id="cGZTgCIqckLM"')
start = h.rfind('<div class="brz-posts', 0, pos)
end = close_at(h, start) if start != -1 else None
print('posts widget', start, 'end', end, 'len', (end-start) if end else 0)

# is reuniones inside posts widget?
reun = h.find('data-brz-custom-id="ibvpReunionesRow"')
if reun == -1:
    reun = h.find('Reuniones')
print('reuniones pos', reun, 'inside posts?', start != -1 and end and start < reun < end)

# first item structure
parts = h.split('<div class="brz-posts__item">')
if len(parts) > 1:
    item = parts[1].split('<div class="brz-posts__item">')[0]
    row = re.search(r'brz-row--inner[\s\S]{0,6000}?vn66C67TnOam', item)
    if row:
        chunk = row.group(0)
        print('gap before content col:', chunk[-150:])

# count items inside vs outside posts widget
if start != -1 and end:
    chunk = h[start:end]
    print('items inside widget', chunk.count('brz-posts__item'))
