#!/usr/bin/env python3
import re
import urllib.request

h = urllib.request.urlopen("http://127.0.0.1/quienes-somos/", timeout=20).read().decode("utf-8", "replace")

# hero lorem block
for m in re.finditer(r'data-brz-custom-id="([^"]+)"[^>]*>[\s\S]{0,2000}?Sed ut perspiciatis', h):
    print("BLOCK_ID", m.group(1))

idx = h.find("Sed ut perspiciatis")
if idx != -1:
    print("CONTEXT", h[max(0, idx - 400) : idx + 200])

# title block near quienes somos
for m in re.finditer(r'data-brz-custom-id="([^"]+)"[^>]*>[\s\S]{0,800}?Quienes Somos', h, re.I):
    print("TITLE_BLOCK", m.group(1))
