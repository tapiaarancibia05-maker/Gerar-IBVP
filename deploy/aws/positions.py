#!/usr/bin/env python3
import re, sys
html = open(sys.argv[1], encoding='utf-8').read()
for needle in ['ibvp-sermon-grid', 'ibvp-article-grid', 'd3d1BbGPBbzB', 'u8SD0CBSbrpZ', 'qANUWq_9obBX', 'zCi2gYCSMLQ7', 'vFQPv3a2EyWM']:
    p = html.find(needle)
    print(f'{needle}: {p}')
# context around d3d1BbGPBbzB
idx = html.find('d3d1BbGPBbzB')
if idx >= 0:
    snippet = html[idx:idx+500]
    print('--- d3d1 context ---')
    print('sermon' if 'ibvp-sermon' in snippet else 'no sermon')
    print(re.sub(r'\s+', ' ', snippet[:300]))
