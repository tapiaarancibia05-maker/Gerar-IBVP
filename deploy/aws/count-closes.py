#!/usr/bin/env python3
import re, urllib.request

h = urllib.request.urlopen('http://127.0.0.1/distintivos/', timeout=20).read().decode('utf-8', 'replace')
item = h.split('<div class="brz-posts__item">')[1].split('<div class="brz-posts__item">')[0]

m = re.search(r'qS73EDNRQfpU[\s\S]{0,3000}?vn66C67TnOam', item)
if m:
    gap = m.group(0)
    # from featured id to content col
    after = gap.split('qS73EDNRQfpU', 1)[1]
    before_content = after.split('vn66C67TnOam')[0]
    closes = re.findall(r'</div>', before_content)
    print('closes count:', len(closes))
    print('tail:', before_content[-200:].replace('\n', ' '))

# count direct children of row--inner in raw html (approximate)
row = re.search(r'brz-row--inner[\s\S]{0,8000}?vn66C67TnOam', item)
if row:
    chunk = row.group(0)
    # columns ids in order
    cols = re.findall(r'data-brz-custom-id="([^"]+)"[^>]*>\s*<div class="brz-(?:bg|column__items)', chunk)
    print('column-like ids in row chunk:', cols[:8])

print('version', re.search(r'data-ibvp-distintivos-posts-version="(\d+)"', h).group(1))
