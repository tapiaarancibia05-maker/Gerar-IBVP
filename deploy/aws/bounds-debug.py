#!/usr/bin/env python3
import re, sys
html = open(sys.argv[1], encoding='utf-8').read()

def find_heading(label):
    pattern = r'<div class="brz-rich-text[^"]*"[^>]*data-brz-custom-id="([^"]+)"[^>]*>\s*<div data-brz-translate-text="1">(.*?)</div>\s*</div>'
    for m in re.finditer(pattern, html, re.S):
        t = re.sub(r'<[^>]+>', ' ', m.group(2))
        t = ' '.join(t.split())
        if t.lower() == label.lower():
            return m.start(), m.group(1)
    return None, None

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

def row_bounds(heading_pos):
    before = html[:heading_pos]
    starts = [m.start() for m in re.finditer(r'<div class="brz-row__container', before)]
    for row_start in reversed(starts):
        row_end = find_div_close(html, row_start)
        if row_end and heading_pos < row_end:
            return row_start, row_end
    return None, None

for label in ['Últimos Artículos', 'Reuniones']:
    p, cid = find_heading(label)
    rs, re = row_bounds(p)
    print(label, 'text', p, 'row', rs, '-', re, 'id', cid)

ag = html.find('ibvp-article-grid')
print('article_grid', ag)
