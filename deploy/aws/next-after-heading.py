#!/usr/bin/env python3
import re, sys
h = open(sys.argv[1], encoding='utf-8').read()

def next_after_heading(heading_cid):
    i = h.find(heading_cid)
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
    tail = h[row_end:row_end+2500]
    rows = re.findall(r'data-brz-custom-id="([^"]+)"', tail[:2000])
    texts = []
    for m in re.finditer(r'data-brz-translate-text="1">(.*?)</div>', tail[:2500], re.S):
        t = re.sub(r'<[^>]+>', ' ', m.group(1))
        t = ' '.join(t.split())[:60]
        if t: texts.append(t)
    print(f'After {heading_cid}: rows={rows[:12]} texts={texts}')

import sys
ids = sys.argv[2:] if len(sys.argv) > 2 else ['qANUWq_9obBX', 'zCi2gYCSMLQ7']
for cid in ids:
    next_after_heading(cid)
