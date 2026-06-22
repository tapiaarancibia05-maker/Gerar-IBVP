#!/usr/bin/env python3
import re, sys

def analyze(path, slug):
    html = open(path, encoding='utf-8', errors='replace').read()
    print(f'\n=== {slug} ===')
    for label in ['Últimos Sermones', 'Últimos Artículos', 'Otros Artículos', 'Otros Distintivos', 'Reuniones', 'ibvp-sermon-grid', 'ibvp-article-grid', 'Estudio Bíblico', 'Servicio Dominical']:
        i = html.find(label)
        print(f'  {label}: pos={i}')

    # map rich-text headings to custom ids
    for m in re.finditer(
        r'data-brz-custom-id="([^"]+)"[^>]*>.*?<div data-brz-translate-text="1">(.*?)</div>\s*</div>',
        html, re.S
    ):
        text = re.sub(r'<[^>]+>', ' ', m.group(2))
        text = re.sub(r'\s+', ' ', text).strip()[:80]
        if any(k in text for k in ['Sermon', 'sermon', 'Art', 'art', 'Distint', 'distint', 'Reunion', 'reunion', 'Otros', 'otros', 'Domingo', 'Estudio']):
            print(f'  ID {m.group(1)}: {text}')

    sg = html.find('ibvp-sermon-grid')
    ag = html.find('ibvp-article-grid')
    for name, pos in [('sermon-grid', sg), ('article-grid', ag)]:
        if pos < 0:
            continue
        chunk = html[max(0,pos-1500):pos+200]
        ids = re.findall(r'data-brz-custom-id="([^"]+)"', chunk)
        print(f'  near {name}: ...{ids[-6:]}')

if __name__ == '__main__':
    for path, slug in zip(sys.argv[1::2], sys.argv[2::2]):
        analyze(path, slug)
