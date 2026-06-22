#!/usr/bin/env python3
import re
import subprocess
import urllib.request

BASE = "http://127.0.0.1"
TARGETS = ("/sermones/", "/articulos/")

out = subprocess.check_output(["sudo", "php", "/tmp/list-wp-slugs.php"], text=True, timeout=90)
paths = ["/", "/home/"]
for line in out.splitlines():
    parts = line.split("\t", 2)
    if len(parts) == 3:
        paths.append("/" + parts[1] + "/")

seen = set()
for path in paths:
    if path in seen:
        continue
    seen.add(path)
    try:
        html = urllib.request.urlopen(BASE + path, timeout=20).read().decode("utf-8", "replace")
    except Exception as e:
        print(f"SKIP {path}: {e}")
        continue
    hits = []
    for t in TARGETS:
        # href links
        for m in re.finditer(r'href=["\']([^"\']+)["\']', html, re.I):
            href = m.group(1)
            if t in href or href.rstrip("/").endswith(t.rstrip("/")):
                # get link text context
                start = max(0, m.start() - 120)
                chunk = re.sub(r"\s+", " ", html[start:m.end() + 80])
                text_m = re.search(r">([^<]{1,60})<", html[m.end():m.end()+200])
                label = text_m.group(1).strip() if text_m else ""
                hits.append((t, href, label))
    if hits:
        print(f"\n{path}")
        for t, href, label in hits:
            print(f"  -> {href}  ({label or 'sin texto'})")
