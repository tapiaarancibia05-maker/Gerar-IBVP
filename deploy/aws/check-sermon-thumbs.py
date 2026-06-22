#!/usr/bin/env python3
import re, urllib.request

h = urllib.request.urlopen('http://127.0.0.1/sermones/', timeout=20).read().decode('utf-8','replace')
cards = re.findall(r'<article class="ibvp-sermon-card[^"]*">[\s\S]*?</article>', h)
print('cards', len(cards))
for i, c in enumerate(cards):
    title = re.search(r'ibvp-sermon-card__title">([^<]+)', c)
    img = re.search(r'ibvp-sermon-card__thumb" src="([^"]+)"', c)
    fb = re.search(r'data-fallback="([^"]+)"', c)
    href = re.search(r'href="([^"]+)"', c)
    print(f"\n--- {i+1} ---")
    print('title:', title.group(1)[:80] if title else '?')
    print('href:', href.group(1) if href else '?')
    print('thumb:', img.group(1) if img else '?')
    print('fallback:', fb.group(1) if fb else '?')
