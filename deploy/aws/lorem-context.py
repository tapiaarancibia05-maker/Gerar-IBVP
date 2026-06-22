#!/usr/bin/env python3
import urllib.request

html = urllib.request.urlopen("http://127.0.0.1/articulos/", timeout=20).read().decode("utf-8", "replace")
pos = html.lower().find("lorem ipsum")
print(html[pos-300:pos+200])
