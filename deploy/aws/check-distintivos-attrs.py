#!/usr/bin/env python3
import re, urllib.request
h = urllib.request.urlopen("http://127.0.0.1/distintivos/", timeout=20).read().decode("utf-8", "replace")
for m in re.findall(r'data-ibvp-[a-z-]+="[^"]*"', h):
    print(m)
print('Rodrigo', 'Rodrigo' in h)
