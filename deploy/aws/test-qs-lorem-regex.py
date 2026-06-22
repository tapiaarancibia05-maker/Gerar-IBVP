#!/usr/bin/env python3
import re
import urllib.request

h = urllib.request.urlopen("http://127.0.0.1/quienes-somos/", timeout=20).read().decode("utf-8", "replace")

pattern = r'<div id="" class="brz-css-d-wrapper[^"]*brz-wrapper[^"]*"[^>]*>\s*<div class="brz-rich-text[^"]*"[^>]*data-brz-custom-id="epEJtTJJ84qO"[^>]*>.*?</div>\s*</div>'
m = re.search(pattern, h, re.S)
print("MATCH", bool(m), "LEN", len(m.group(0)) if m else 0)

new = re.sub(pattern, '', h, count=1, flags=re.S)
print("SED_BEFORE", "Sed ut" in h)
print("SED_AFTER", "Sed ut" in new)
print("QUIENES_AFTER", "Quienes Somos" in new)
print("SECTIONS_BEFORE", h.count("brz-section"), "AFTER", new.count("brz-section"))
