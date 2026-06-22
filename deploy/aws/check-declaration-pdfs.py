#!/usr/bin/env python3
import glob
import os
import re
import urllib.error
import urllib.parse
import urllib.request

BASE = "http://127.0.0.1"
UPLOADS = "/var/www/html/wp-content/uploads"

pages = [
    "la-declaracion-sobre-la-justicia-social-y-el-evangelio",
    "declaracion-ligonier-sobre-cristologia",
    "declaracion-de-chicago-sobre-la-inerrancia-biblica",
    "declaracion-de-fe-de-los-miembros-de-la-iglesia",
    "declaracion-doctrinal-de-la-iglesia",
]

for slug in pages:
    print(f"\n=== {slug} ===")
    html = urllib.request.urlopen(f"{BASE}/{slug}/", timeout=20).read().decode("utf-8", "replace")
    pdfs = re.findall(r'href="([^"]+\.pdf[^"]*)"', html, re.I)
    if not pdfs:
        print("  (no pdf links in HTML)")
        continue
    for href in pdfs[:2]:
        path = urllib.parse.urlparse(href).path
        url = BASE + path
        try:
            r = urllib.request.urlopen(url, timeout=10)
            print(f"  OK {r.status} {os.path.basename(path)}")
        except urllib.error.HTTPError as e:
            print(f"  HTTP {e.code} link={path}")
            # find similar files on disk
            folder = os.path.dirname(UPLOADS + path.split("/uploads", 1)[-1])
            if os.path.isdir(folder):
                stem = re.sub(r"[^a-z0-9]", "", os.path.basename(path).lower())[:20]
                for f in sorted(os.listdir(folder)):
                    if f.lower().endswith(".pdf"):
                        norm = re.sub(r"[^a-z0-9]", "", f.lower())
                        if stem[:12] in norm or norm[:12] in stem:
                            print(f"    disk candidate: {repr(f)}")
