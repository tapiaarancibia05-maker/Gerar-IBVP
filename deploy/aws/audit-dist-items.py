#!/usr/bin/env python3
import re, urllib.request

h = urllib.request.urlopen('http://127.0.0.1/distintivos/', timeout=20).read().decode('utf-8','replace')
pos = h.find('data-brz-custom-id="cGZTgCIqckLM"')
start = h.rfind('<div class="brz-posts', 0, pos)
chunk = h[start:start+20000]
items = [m.start() for m in re.finditer(r'<div class="brz-posts__item">', chunk)]
print('item offsets in widget:', items)
for i, off in enumerate(items[:3]):
    snip = chunk[off:off+400]
    cols = re.findall(r'data-brz-custom-id="([^"]+)"', snip[:3500])
    print(f'item{i+1} ids:', cols[:8])

# between item 1 and 2
if len(items) >= 2:
    between = chunk[items[0]:items[1]][-200:]
    print('end item1:', between)

# pagination context
pag = chunk.find('brz-posts__pagination')
print('pag context:', chunk[max(0,pag-150):pag+100] if pag!=-1 else 'none')
