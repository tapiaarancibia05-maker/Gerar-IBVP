#!/usr/bin/env python3
import re
import urllib.request

h = urllib.request.urlopen("http://127.0.0.1/quienes-somos/", timeout=20).read().decode("utf-8", "replace")
needle = "Vivimos en Chile durante un año"
print("occurrences=", h.count(needle))
idx = h.find(needle)
if idx != -1:
    print(h[idx:idx+300])
