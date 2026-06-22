#!/usr/bin/env python3
import re, sys
h = open(sys.argv[1], encoding='utf-8').read()
cid = 'deQntpP34WVX'
i = h.find(cid)
before = h[:i]
row_start = before.rfind('<div class="brz-row__container')
depth = 0
row_end = None
for j in range(row_start, len(h)):
    if h[j:j+4] == '<div':
        depth += 1
    elif h[j:j+6] == '</div>':
        depth -= 1
        if depth == 0:
            row_end = j + 6
            break
tail = h[row_end:row_end+2000]
rows = re.findall(r'data-brz-custom-id="([^"]+)"', tail[:1500])
print('next after sermones row:', rows[:15])
# rich text in next 1500
for m in re.finditer(r'data-brz-translate-text="1">(.*?)</div>', tail[:2000], re.S):
    t = re.sub(r'<[^>]+>', ' ', m.group(1))
    t = ' '.join(t.split())[:50]
    if t: print('text:', t)
