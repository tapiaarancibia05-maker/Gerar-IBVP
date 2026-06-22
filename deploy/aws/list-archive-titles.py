#!/usr/bin/env python3
import re
import urllib.request

html = urllib.request.urlopen("http://127.0.0.1/sermones/", timeout=20).read().decode("utf-8", "replace")
# extract post card titles in order
titles = re.findall(r'class="brz-posts__title[^"]*"[^>]*>\s*<a[^>]*>([^<]+)</a>', html)
print("sermones card titles:", len(titles))
for t in titles[:12]:
    print(" ", t.strip())

html2 = urllib.request.urlopen("http://127.0.0.1/articulos/", timeout=20).read().decode("utf-8", "replace")
titles2 = re.findall(r'class="brz-posts__title[^"]*"[^>]*>\s*<a[^>]*>([^<]+)</a>', html2)
print("\narticulos card titles:", len(titles2))
for t in titles2[:12]:
    print(" ", t.strip())
