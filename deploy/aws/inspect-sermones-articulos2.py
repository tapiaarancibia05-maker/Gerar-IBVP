#!/usr/bin/env python3
import re
import urllib.request

def inspect(slug):
    html = urllib.request.urlopen(f"http://127.0.0.1/{slug}/", timeout=20).read().decode("utf-8", "replace")
    print(f"\n{'='*60}\n/{slug}/\n{'='*60}")
    # lorem blocks
    for m in re.finditer(r'data-brz-custom-id="([^"]+)"', html):
        cid = m.group(1)
        start = m.start()
        chunk = html[start:start+2500]
        if re.search(r'lorem ipsum|sed ut perspiciatis', chunk, re.I):
            print(f"LOREM block: {cid}")
    # no-image context
    for m in re.finditer(r'no-image\.png', html):
        chunk = html[max(0,m.start()-500):m.start()+200]
        ids = re.findall(r'data-brz-custom-id="([^"]+)"', chunk)
        print(f"no-image near ids: {ids[-3:]}")
    # rodrigo context - brizy native author blocks
    for m in re.finditer(r'Rodrigo', html):
        chunk = html[max(0,m.start()-800):m.start()+400]
        if 'brz-posts' in chunk or 'brz-image' in chunk or 'brz-rich-text' in chunk:
            ids = re.findall(r'data-brz-custom-id="([^"]+)"', chunk)
            print(f"Rodrigo in card, ids: {ids}")
            break
    # find brz-posts widgets
    for m in re.finditer(r'<div class="brz-posts[^"]*"[^>]*data-brz-custom-id="([^"]+)"', html):
        print(f"brz-posts widget: {m.group(1)}")
    # hero title area
    title_pos = html.lower().find(slug.capitalize() if slug=='sermones' else 'art')
    if slug == 'articulos':
        title_pos = html.find('>Articulos<') 
        if title_pos < 0:
            title_pos = html.find('>Artículos<')
    else:
        title_pos = html.find('>Sermones<')
    if title_pos >= 0:
        chunk = html[title_pos:title_pos+5000]
        ids = re.findall(r'data-brz-custom-id="([^"]+)"', chunk)
        print(f"after title ids: {ids[:8]}")

for s in ('sermones', 'articulos'):
    inspect(s)
