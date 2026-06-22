#!/usr/bin/env python3
import re, sys
html = open(sys.argv[1], encoding='utf-8').read()

def pos_exact(label):
    pattern = r'<div class="brz-rich-text[^"]*"[^>]*data-brz-custom-id="([^"]+)"[^>]*>\s*<div data-brz-translate-text="1">(.*?)</div>\s*</div>'
    for m in re.finditer(pattern, html, re.S):
        t = re.sub(r'<[^>]+>', ' ', m.group(2))
        t = ' '.join(t.split())
        if t.lower() == label.lower():
            return m.start()
    return None

markers = [
    ('distintivos', pos_exact('Otros Distintivos')),
    ('sermones', pos_exact('Últimos Sermones')),
    ('sermon_grid', html.find('ibvp-sermon-grid')),
    ('articulos', pos_exact('Últimos Artículos')),
    ('article_grid', html.find('ibvp-article-grid')),
    ('reuniones', pos_exact('Reuniones')),
    ('reuniones_row', html.find('ibvpReunionesRow')),
    ('servicio', html.find('Servicio Dominical')),
]
markers.sort(key=lambda x: x[1] if x[1] is not None and x[1] >= 0 else 999999)
for k, p in markers:
    ok = ''
    if k == 'sermon_grid' and p > 0:
        sp = pos_exact('Últimos Sermones')
        ap = pos_exact('Últimos Artículos')
        # find row start for articulos
        if ap:
            before = html[:ap]
            rs = before.rfind('<div class="brz-row__container')
            ok = ' OK' if sp and rs > 0 and sp < p < rs else ' BAD'
    if k == 'article_grid' and p > 0:
        ap = pos_exact('Últimos Artículos')
        rp = pos_exact('Reuniones')
        if ap:
            before = html[:ap]
            rs = before.rfind('<div class="brz-row__container')
            re = before.rfind('<div class="brz-row__container', 0, rs) if rs > 0 else -1
            row_end_guess = html.find('</div>', ap)
            ok = ' OK' if rs > 0 and p > rs and (rp is None or p < rp) else ' BAD'
    pstr = 'missing' if p is None or p < 0 else str(p)
    print(f'{k:16s} {pstr:>8s}{ok}')
