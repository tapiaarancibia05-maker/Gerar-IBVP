#!/usr/bin/env python3
import re
import urllib.request

html = urllib.request.urlopen("http://127.0.0.1/sermones/", timeout=20).read().decode("utf-8", "replace")
idx = html.find("brz-posts")
print("first brz-posts at", idx)
print(html[idx:idx+400] if idx>=0 else "none")
ids = re.findall(r'data-brz-custom-id="([^"]+)"', html[idx:idx+15000] if idx>=0 else html)
print("ids near posts:", ids[:20])
