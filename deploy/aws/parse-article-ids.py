#!/usr/bin/env python3
import re
import sys

html_path = sys.argv[1] if len(sys.argv) > 1 else '/tmp/article.html'
html = open(html_path, 'r', encoding='utf-8', errors='replace').read()

labels = [
    'Últimos Sermones',
    'Últimos Artículos',
    'Reuniones',
    'Ubicación',
    'Contáctenos',
    '548 Kacey',
    'Lorem ipsum',
    'Servicio Dominical',
]

for label in labels:
    i = html.find(label)
    if i == -1:
        print(f'{label}: NOT FOUND')
        continue

    chunk = html[max(0, i - 1200): i + 400]
    ids = re.findall(r'data-brz-custom-id="([^"]+)"', chunk)
    print(f'{label}: pos={i}')
    print(f'  custom_ids (last 8): {ids[-8:]}')

# Map each custom-id to nearby visible text snippet
print('\n--- ID to text map (rich-text headings) ---')
for m in re.finditer(
    r'data-brz-custom-id="([^"]+)"[^>]*>.*?<div data-brz-translate-text="1">(.*?)</div>\s*</div>',
    html,
    re.S,
):
    cid, inner = m.group(1), m.group(2)
    text = re.sub(r'<[^>]+>', ' ', inner)
    text = re.sub(r'\s+', ' ', text).strip()
    if any(k in text for k in ['Sermon', 'sermon', 'Art', 'art', 'Cont', 'Direc', 'Email', 'Kacey', 'Lorem', 'Reunion', 'Ubic', 'Domingo', 'Estudio']):
        print(f'{cid}: {text[:120]}')

print('\n--- Rows after headings ---')
for cid, label in [('tEYKuPs4IVeS', 'sermons'), ('s3JwhY4qCZFw', 'articles')]:
    pos = html.find(f'data-brz-custom-id="{cid}"')
    chunk = html[pos:pos + 20000]
    rows = re.findall(r'<div class="brz-row__container[^"]*" data-brz-custom-id="([^"]+)"', chunk)
    print(f'{label}: first rows after heading: {rows[:5]}')

print('\n--- Maps ---')
for m in re.finditer(
    r'data-brz-custom-id="([^"]+)"[^>]*>.*?<iframe[^>]*src="([^"]+)"',
    html,
    re.S,
):
    cid, src = m.group(1), m.group(2)
    if 'maps' in src or 'google' in src:
        print(f'{cid}: {src[:140]}')

print('\n--- Map near address ---')
addr_pos = html.find('data-brz-custom-id="nvxGkzV5KzhH"')
chunk = html[addr_pos - 5000:addr_pos + 20000]
for m in re.finditer(r'data-brz-custom-id="([^"]+)"', chunk):
    pass
maps = re.findall(r'data-brz-custom-id="([^"]+)"[^>]*class="brz-map', chunk)
print('map ids near address:', maps)
rows = re.findall(r'<div class="brz-row__container[^"]*" data-brz-custom-id="([^"]+)"', chunk)
print('rows near address:', rows[:8])

print('\n--- All brz-map custom ids ---')
for m in re.finditer(r'class="brz-map[^"]*" data-brz-custom-id="([^"]+)"', html):
    print(m.group(1))
for m in re.finditer(r'data-brz-custom-id="([^"]+)"[^>]*class="brz-map', html):
    print('alt', m.group(1))

print('\n--- Article row structure ---')
for row_id in ['zEZfu7_m9XqF', 'nNoOwh1u5UF4', 'k6eecZvf9n86']:
    pos = html.find(f'data-brz-custom-id="{row_id}"')
    if pos == -1:
        print(row_id, 'NOT FOUND')
        continue
    chunk2 = html[pos:pos+8000]
    has_post = 'brz-posts' in chunk2 or 'brz-post' in chunk2
    has_youtube = 'youtube' in chunk2.lower() or 'brz-video' in chunk2
    print(row_id, 'has_post_loop=', has_post, 'has_youtube=', has_youtube)
