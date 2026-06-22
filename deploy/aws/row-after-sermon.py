#!/usr/bin/env python3
import re, sys
h = open(sys.argv[1], encoding='utf-8').read()
i = h.find('qANUWq_9obBX')
# find enclosing row__container
before = h[:i]
starts = [m.start() for m in re.finditer(r'<div class="brz-row__container', before)]
row_start = starts[-1] if starts else -1
end = h.find('</div>', i)
# find row end - count divs from row_start
depth = 0
for j in range(row_start, min(row_start + 3000, len(h))):
    if h[j:j+4] == '<div':
        depth += 1
    elif h[j:j+6] == '</div>':
        depth -= 1
        if depth == 0:
            print('row after sermones heading:')
            print(h[row_start:j+6][:800])
            break
