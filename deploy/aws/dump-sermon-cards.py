#!/usr/bin/env python3
import re
import urllib.request

html = urllib.request.urlopen("http://127.0.0.1/sermones/", timeout=20).read().decode("utf-8", "replace")
# split by post items
parts = re.split(r'<div class="brz-posts__item">', html)
print("items", len(parts)-1)
for i, part in enumerate(parts[1:4], 1):
    href = re.search(r'href="([^"]+)"', part)
    title = re.search(r'class="brz-posts__title[^"]*"[^>]*>\s*<a[^>]*>([^<]+)', part)
    print(f" card{i} href={href.group(1) if href else '?'} title={title.group(1).strip() if title else '?'}")

# hero lorem block full id
m = re.search(r'(data-brz-custom-id="rsosebrhjxfhtacqexbtyfvdteeltahyzofp"[\s\S]{0,500})', html)
if m:
    print("\nhero block snippet:", m.group(1)[:300])
