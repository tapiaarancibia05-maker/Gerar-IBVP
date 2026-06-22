#!/usr/bin/env python3
import re
import subprocess
import urllib.request

BASE = "http://127.0.0.1"
out = subprocess.check_output(["sudo", "php", "/tmp/list-wp-slugs.php"], text=True, timeout=90)
# sample a few single posts
samples = []
for line in out.splitlines():
    ptype, slug, title = line.split("\t", 2)
    if ptype == "post" and len(samples) < 5:
        samples.append("/" + slug + "/")

for path in samples:
    html = urllib.request.urlopen(BASE + path, timeout=20).read().decode("utf-8", "replace")
    links = [m for m in re.findall(r'href=["\']([^"\']+)["\']', html, re.I)
             if "sermon" in m.lower() or "articul" in m.lower()]
    if links:
        print(path, "->", links[:5])
