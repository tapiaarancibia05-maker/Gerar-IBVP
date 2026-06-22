#!/usr/bin/env python3
import urllib.request
h = urllib.request.urlopen('http://127.0.0.1/articulos/', timeout=20).read().decode('utf-8','replace')
pag = h.find('<div class="brz-posts__pagination">')
print(h[pag-300:pag+100])
