#!/usr/bin/env python3
import re, sys
html = open(sys.argv[1], encoding='utf-8').read()
ag = html.find('ibvp-article-grid')
sg = html.find('ibvp-sermon-grid')
dg = html.find('Otros Distintivos')
print('positions distintivos', dg, 'sermon', sg, 'article', ag)
# content between articulos heading and article grid
idx = html.find('zCi2gYCSMLQ7')
if idx < 0:
    idx = html.find('Últimos Artículos')
chunk = html[idx:ag+200] if ag > idx else ''
print('between heading and grid:', 'brz-posts' in chunk, 'ibvp-article' in chunk)
print('native posts after articulos', html.find('brz-posts', idx if idx>=0 else 0))
# snippet at article grid
if ag >= 0:
    print('--- grid snippet ---')
    print(html[ag:ag+400])
