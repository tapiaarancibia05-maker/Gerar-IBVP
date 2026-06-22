#!/usr/bin/env python3
import re, sys
html = open(sys.argv[1], encoding='utf-8', errors='replace').read()
for rid in ['u8SD0CBSbrpZ','kGHT5hOqKu67','aF4d9v1ftvXm','deQntpP34WVX']:
    pos = html.find(f'data-brz-custom-id="{rid}"')
    if pos < 0:
        print(rid, 'MISSING')
        continue
    chunk = html[pos:pos+5000]
    print(rid, 'posts=', 'brz-posts' in chunk, 'ibvp=', 'ibvp' in chunk[:500])
