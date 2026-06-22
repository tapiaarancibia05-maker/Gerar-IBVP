#!/usr/bin/env python3
import urllib.request

h = urllib.request.urlopen('http://127.0.0.1/distintivos/', timeout=20).read().decode('utf-8','replace')
posts = h.find('data-brz-custom-id="cGZTgCIqckLM"')
last = h.rfind('<div class="brz-posts__item">', 0, posts+50000)
print('last item at', last)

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

end = close_at(h, last)
print('item end', end)
print('context at end:', h[end-80:end+200])
pag = h.find('<div class="brz-posts__pagination">')
print('pag offset', pag, 'before end?', pag < end if end else 'n/a')
