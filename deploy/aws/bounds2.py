#!/usr/bin/env python3
import re, sys
html = open(sys.argv[1], encoding='utf-8').read()

def find_heading(label):
    pattern = r'<div class="brz-rich-text[^"]*"[^>]*>\s*<div data-brz-translate-text="1">(.*?)</div>\s*</div>'
    for m in re.finditer(pattern, html, re.S):
        t = re.sub(r'<[^>]+>', ' ', m.group(1))
        t = ' '.join(t.split())
        if t.lower() == label.lower():
            return m.start()
    return None

def find_div_close(html, start):
    depth = 0
    for i in range(start, len(html)):
        if html[i:i+4] == '<div':
            depth += 1
        elif html[i:i+6] == '</div>':
            depth -= 1
            if depth == 0:
                return i + 6
    return None

label = 'Últimos Artículos'
pos = find_heading(label)
print('heading', pos)
before = html[:pos]
starts = [m.start() for m in re.finditer(r'<div class="brz-row__container', before)]
print('rows before', len(starts))
for rs in reversed(starts[-8:]):
    re = find_div_close(html, rs)
    print(' row', rs, 'end', re, 'contains', pos < re if re else False)
