#!/usr/bin/env python3
import urllib.request

h = urllib.request.urlopen("http://127.0.0.1/articulos/", timeout=20).read().decode("utf-8", "replace")
parts = h.split('<div class="brz-posts__item">')
# end of item 1
end = parts[1]
idx = end.find('<div class="brz-posts__item">')
if idx == -1:
    idx = len(end)
tail = end[max(0,idx-200):idx]
head = parts[2][:200] if len(parts) > 2 else ''
print('END ITEM1:', tail)
print('START ITEM2 INNER:', head)
