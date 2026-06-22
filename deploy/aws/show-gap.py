#!/usr/bin/env python3
import re, urllib.request
h = urllib.request.urlopen('http://127.0.0.1/articulos/', timeout=20).read().decode('utf-8','replace')
m = re.search(r'data-brz-custom-id="xYlXbZOIGd3D"[\s\S]{0,2000}?data-brz-custom-id="m9E8Jrc9mck0"', h)
print(m.group(0)[-400:] if m else 'no match')
