#!/usr/bin/env python3
import re
import urllib.request

html = urllib.request.urlopen("http://127.0.0.1/sermones/", timeout=20).read().decode("utf-8", "replace")
print("size", len(html))
print("href to posts", len(re.findall(r'href="http://3\.236\.144\.229/[^"]+/"', html)))
for m in re.finditer(r'href="(http://3\.236\.144\.229/[^"]+/)"', html):
    u = m.group(1)
    if "bpage" not in u and u.count('/') > 4:
        print(" ", u)
