#!/usr/bin/env python3
import re
import urllib.request

h = urllib.request.urlopen(
    "http://127.0.0.1/la-declaracion-sobre-la-justicia-social-y-el-evangelio/",
    timeout=30,
).read().decode("utf-8", "replace")

pid = "tdU8tPgamQsv"
start = h.find(f'data-brz-custom-id="{pid}"')
end = h.find('data-brz-custom-id="wsfUcQ5grKXU"', start)
chunk = h[start:end if end != -1 else start + 80000]

for i, m in enumerate(re.finditer(r".{0,60}Rodrigo.{0,60}", chunk)):
    print(i + 1, m.group(0).replace("\n", " "))

# check if bV2MvPtHmJ16 still exists
print("bV2MvPtHmJ16 count", chunk.count("bV2MvPtHmJ16"))
print("kZfj0IzVLIEe count", chunk.count("kZfj0IzVLIEe"))
