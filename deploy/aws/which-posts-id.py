#!/usr/bin/env python3
import re, urllib.request
h = urllib.request.urlopen('http://127.0.0.1/distintivos/', timeout=20).read().decode('utf-8','replace')
for pid in ['cGZTgCIqckLM','pJFCimUUmZgk','tdU8tPgamQsv']:
    print(pid, pid in h)
print('version', re.search(r'data-ibvp-distintivos-posts-version="(\d+)"', h).group(1))
