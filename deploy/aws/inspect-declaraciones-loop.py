#!/usr/bin/env python3
import re
import urllib.request

h = urllib.request.urlopen(
    "http://127.0.0.1/la-declaracion-sobre-la-justicia-social-y-el-evangelio/",
    timeout=30,
).read().decode("utf-8", "replace")

idx = h.find("Rodrigo")
print(h[idx-500:idx+200])
