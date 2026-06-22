#!/usr/bin/env python3
import re
import urllib.request

html = urllib.request.urlopen("http://127.0.0.1/articulos/", timeout=20).read().decode("utf-8", "replace")
for cid in ["p7SOqmu3broY", "f46sr84mvCDM", "ehlKtdvg_mUo", "jzuQTabWd6wd", "fVgcMSBdaMjp", "ul1blCfAG1qL", "vPd7QmEE02k9", "ggHaisOOnLgb"]:
    m = re.search(r'data-brz-custom-id="' + cid + r'"[\s\S]{0,2000}', html)
    if not m:
        print(cid, "MISSING")
        continue
    t = re.sub(r"<[^>]+>", " ", m.group(0))
    t = " ".join(t.split())
    print(f"\n{cid}:\n  {t[:220]}")
