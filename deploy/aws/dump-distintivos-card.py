#!/usr/bin/env python3
import urllib.request

html = urllib.request.urlopen("http://127.0.0.1/distintivos/", timeout=20).read().decode("utf-8", "replace")
part = html.split('<div class="brz-posts__item">')
card = part[1]
end = card.find('<div class="brz-posts__item">')
if end == -1:
    end = card.find('<div class="brz-posts__pagination">')
if end != -1:
    card = card[:end]
print(card[:12000])
