#!/usr/bin/env python3
import re, sys
html = open(sys.argv[1], encoding='utf-8').read()
s = html.find('qANUWq_9obBX')
a = html.find('zCi2gYCSMLQ7')
chunk = html[s:a] if s >= 0 and a >= 0 else ''
print('chunk len', len(chunk))
rows = re.findall(r'<div class="brz-row__container[^"]*" data-brz-custom-id="([^"]+)"', chunk)
print('rows between sermones and articulos headings:', rows)
# rows after articulos heading until sermon grid
a2 = html.find('zCi2gYCSMLQ7')
sg = html.find('ibvp-sermon-grid')
chunk2 = html[a2:sg] if a2 >= 0 and sg >= 0 else ''
rows2 = re.findall(r'<div class="brz-row__container[^"]*" data-brz-custom-id="([^"]+)"', chunk2)
print('rows between articulos heading and sermon grid:', rows2)
