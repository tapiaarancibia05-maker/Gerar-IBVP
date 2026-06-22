#!/usr/bin/env python3
import re
import urllib.request

h = urllib.request.urlopen("http://127.0.0.1/distintivos/").read().decode("utf-8", "replace")

m = re.search(r'qS73EDNRQfpU.*?(<div class="brz-columns[^>]*vn66C67TnOam)', h, re.S)
if m:
    gap = h[m.start():m.start(1)]
    print("closings before content col:", gap.count("</div>"))

posts = h.find("data-ibvp-distintivos-list")
item1 = h.find("brz-posts__item")
reunion = h.find("Reuniones")
print("posts marker", posts, "item1", item1, "reunion", reunion)

idx = h.find("Servicio Dominical")
before = h[:idx]
print("posts items before reunion:", before.count("brz-posts__item"))

# pagination parent check - find pagination and look back
pag = h.find("brz-posts__pagination")
if pag != -1:
    snippet = h[max(0, pag - 200):pag + 100]
    print("before pagination:", snippet[-200:].replace("\n", " ")[:200])
