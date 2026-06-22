#!/usr/bin/env python3
import re, sys
html = open(sys.argv[1], encoding='utf-8').read()
start = html.find('zCi2gYCSMLQ7')
end = html.find('Reuniones', start)
if end < 0:
    end = html.find('onshQGPMBlxT', start)
chunk = html[start:end] if start >= 0 else ''
print('chunk len', len(chunk))
print('ibvp-article-grid', chunk.count('ibvp-article-grid'))
print('brz-posts', chunk.count('brz-posts'))
print('ibvpLatestArticles', chunk.count('ibvpLatestArticles'))
# list row ids in chunk
rows = re.findall(r'data-brz-custom-id="([^"]+)"', chunk)
print('ids:', rows[:25])
