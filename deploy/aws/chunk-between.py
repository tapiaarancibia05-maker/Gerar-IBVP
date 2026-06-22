#!/usr/bin/env python3
import re, sys
html = open(sys.argv[1], encoding='utf-8').read()
d = html.find('vFQPv3a2EyWM')
s = html.find('qANUWq_9obBX')
chunk = html[d:s] if d >= 0 and s >= 0 else ''
rows = re.findall(r'data-brz-custom-id="([^"]+)"', chunk)
print('rows between distintivos and sermones:', rows)
print('sermon in chunk', 'ibvp-sermon-grid' in chunk)
print('article in chunk', 'ibvp-article-grid' in chunk)
# find native post loop rows under distintivos
for label in ['u8SD0CBSbrpZ', 'd3d1BbGPBbzB', 'ibvpYoutubeSermons']:
    print(label, html.find(label))
