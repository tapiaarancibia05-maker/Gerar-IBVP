#!/usr/bin/env python3
import re
import urllib.request

html = urllib.request.urlopen("http://127.0.0.1/articulos/", timeout=20).read().decode("utf-8", "replace")

for label in ("Kacey Green", "Contáctenos", "consulta", "Lorem", "lorem", "iglesiabiblicavalpo"):
    pos = html.find(label) if label != "lorem" else html.lower().find(label)
    if pos < 0:
        print(label, ": not found")
        continue
    chunk = html[max(0,pos-1200):pos+600]
    ids = re.findall(r'data-brz-custom-id="([^"]+)"', chunk)
    print(f"\n=== {label} @ {pos} ===")
    print("ids:", ids[-5:])
    text = re.sub(r"<[^>]+>", " ", chunk)
    print("text:", " ".join(text.split())[-200:])

# probe configured ids
for cid in ["vPd7QmEE02k9", "fVgcMSBdaMjp", "ul1blCfAG1qL", "jnAvJZHHfILU"]:
    if cid in html:
        m = re.search(r'data-brz-custom-id="' + cid + r'"[\s\S]{0,1200}', html)
        if m:
            t = re.sub(r"<[^>]+>", " ", m.group(0))
            print(f"\nblock {cid}: {' '.join(t.split())[:180]}")
