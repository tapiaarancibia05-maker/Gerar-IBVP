#!/usr/bin/env python3
import urllib.request
h = urllib.request.urlopen('http://127.0.0.1/articulos/', timeout=20).read().decode('utf-8','replace')
parts = h.split('<div class="brz-posts__item">')
item = parts[1].split('<div class="brz-posts__item">')[0]
p = item.find('xYlXbZOIGd3D')
print(item[p:p+1200])
