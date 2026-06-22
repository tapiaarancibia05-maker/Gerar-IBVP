#!/usr/bin/env python3
import re, sys
html = open(sys.argv[1], encoding='utf-8').read()

def pos(label):
    pattern = r'<div class="brz-rich-text[^"]*"[^>]*data-brz-custom-id="([^"]+)"[^>]*>\s*<div data-brz-translate-text="1">(.*?)</div>\s*</div>'
    for m in re.finditer(pattern, html, re.S):
        t = re.sub(r'<[^>]+>', ' ', m.group(2))
        t = ' '.join(t.split())
        if label.lower() in t.lower():
            return m.start(), m.group(1), t
    return None, None, None

markers = [
    ('distintivos', 'Otros Distintivos'),
    ('sermon_grid', 'ibvp-sermon-grid'),
    ('sermones', 'Últimos Sermones'),
    ('article_grid', 'ibvp-article-grid'),
    ('articulos', 'Últimos Artículos'),
    ('reuniones', 'Reuniones'),
    ('reuniones_row', 'ibvpReunionesRow'),
    ('servicio', 'Servicio Dominical'),
]

results = []
for key, label in markers:
    if label.startswith('ibvp') or label == 'ibvp-sermon-grid' or label == 'ibvp-article-grid':
        p = html.find(label)
        results.append((p if p >= 0 else 999999, key, label[:40]))
    else:
        p, cid, t = pos(label)
        results.append((p if p is not None else 999999, key, f'{cid}: {t}'))

results.sort()
for p, key, info in results:
    print(f'{p:8d}  {key:16s}  {info}')
