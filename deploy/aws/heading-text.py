#!/usr/bin/env python3
import re, sys
html = open(sys.argv[1], encoding='utf-8').read()
pattern = r'<div class="brz-rich-text[^"]*"[^>]*data-brz-custom-id="([^"]+)"[^>]*>\s*<div data-brz-translate-text="1">(.*?)</div>\s*</div>'
for m in re.finditer(pattern, html, re.S):
    t = re.sub(r'<[^>]+>', ' ', m.group(2))
    t = ' '.join(t.split())
    if any(k in t for k in ['ltimos', 'Otros', 'Reunion', 'Servicio']):
        print(m.group(1), ':', t[:60])
print('sermon', 'ibvp-sermon-grid' in html)
print('article', 'ibvp-article-grid' in html)
print('reuniones row', 'ibvpReunionesRow' in html)
