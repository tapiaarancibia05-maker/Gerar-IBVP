#!/usr/bin/env python3
import re
import urllib.request

html = urllib.request.urlopen("http://127.0.0.1/sermones/", timeout=20).read().decode("utf-8", "replace")
start = html.find('class="brz-posts__item">')
if start < 0:
    print('no item')
else:
    # find second item
    second = html.find('class="brz-posts__item">', start + 10)
    card = html[start:second]
    print('card length', len(card))
    print(card[:500])
    print('...')
    print(card[-200:])
