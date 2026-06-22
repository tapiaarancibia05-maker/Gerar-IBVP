#!/usr/bin/env python3
import re
import urllib.request

h = urllib.request.urlopen("http://127.0.0.1/articulos/", timeout=20).read().decode("utf-8", "replace")
pat = re.compile(
    r'(<div class="brz-posts__wrapper">\s*<div class="brz-posts__item">[\s\S]*?</a></div></div></div></div>)\s*</div>\s*(?=<div class="brz-posts__item">)'
)
print('matches', len(pat.findall(h)))
