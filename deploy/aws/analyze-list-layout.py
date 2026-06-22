#!/usr/bin/env python3
import re
import urllib.request

def analyze(slug):
    h = urllib.request.urlopen(f"http://127.0.0.1/{slug}/", timeout=20).read().decode("utf-8", "replace")
    print(f"\n=== {slug} ===")
    print("items:", h.count('brz-posts__item'))
    print("pagination:", 'brz-posts__pagination' in h)
    pos = h.find('brz-posts__pagination')
    if pos != -1:
        print("pagination context:")
        print(h[max(0, pos-400):pos+600].replace('\n', ' ')[:900])
    # check div balance around posts widget
    m = re.search(r'data-ibvp-(?:archive|distintivos)-list[^>]*>[\s\S]{0,200}', h)
    if m:
        print("marker:", m.group(0)[:200])
    # find structure between items 1 and 2
    parts = h.split('<div class="brz-posts__item">')
    if len(parts) >= 3:
        between = parts[1][-300:] + "|||BETWEEN|||" + parts[2][:300]
        print("between item1 end and item2 start:")
        print(between.replace('\n', ' '))

for slug in ('articulos', 'distintivos'):
    analyze(slug)
