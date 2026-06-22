#!/usr/bin/env python3
import re, urllib.request

h = urllib.request.urlopen('http://127.0.0.1/distintivos/', timeout=20).read().decode('utf-8','replace')
posts_id = 'cGZTgCIqckLM'
m = re.search(r'<div class="brz-posts__pagination">[\s\S]*?</div>', h)
pagination = m.group(0)
offset = m.start()
updated = h[:offset] + h[offset+len(pagination):]
posts_pos = updated.find(f'data-brz-custom-id="{posts_id}"')
last_item = updated.rfind('<div class="brz-posts__item">', 0, posts_pos+80000)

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

item_end = close_at(updated, last_item)
result = updated[:item_end] + pagination + updated[item_end:]
# check pag parent context
p = result.find('<div class="brz-posts__pagination">')
print('insert at', item_end)
print('context:', result[p-60:p+80])
print('before closes after link near pag:', result[p-120:p])
