#!/usr/bin/env python3
import re, sys
html = open(sys.argv[1], encoding='utf-8').read()
pattern = r'<div class="brz-rich-text[^"]*"[^>]*data-brz-custom-id="([^"]+)"[^>]*>\s*<div data-brz-translate-text="1">(.*?)</div>\s*</div>'
for m in re.finditer(pattern, html, re.S):
    t = re.sub(r'<[^>]+>', ' ', m.group(2))
    t = ' '.join(t.split())
    if len(t) < 80:
        print(m.group(1), ':', t)
