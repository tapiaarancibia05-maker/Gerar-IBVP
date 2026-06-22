#!/usr/bin/env python3
import re, sys
html = open(sys.argv[1], encoding='utf-8').read()

def pos_exact(label):
    pattern = r'<div class="brz-rich-text[^"]*"[^>]*data-brz-custom-id="([^"]+)"[^>]*>\s*<div data-brz-translate-text="1">(.*?)</div>\s*</div>'
    for m in re.finditer(pattern, html, re.S):
        t = re.sub(r'<[^>]+>', ' ', m.group(2))
        t = ' '.join(t.split())
        if t.lower() == label.lower():
            return m.start(), m.group(1)
    return None, None

for label in ['Últimos Sermones', 'Últimos Artículos']:
    p, cid = pos_exact(label)
    before = html[:p]
    rs = before.rfind('<div class="brz-row__container')
    print(label, 'text', p, 'row', rs, 'id', cid)

sg = html.find('ibvp-sermon-grid')
ag = html.find('ibvp-article-grid')
print('sermon_grid', sg, 'article_grid', ag)
