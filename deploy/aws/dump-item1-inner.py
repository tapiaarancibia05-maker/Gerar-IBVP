#!/usr/bin/env python3
import re, urllib.request
h = urllib.request.urlopen('http://127.0.0.1/distintivos/', timeout=20).read().decode('utf-8','replace')
parts = h.split('<div class="brz-posts__item">')
item = parts[1].split('<div class="brz-posts__item">')[0]
p = item.find('tjob3zHqOh8_')
print(item[p-200:p+3500])
