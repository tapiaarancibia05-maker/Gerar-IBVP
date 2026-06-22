#!/usr/bin/env python3
import re
from pathlib import Path

h = Path(__file__).resolve().parents[0] / "qs-page.html"
text = h.read_text(encoding="utf-8", errors="replace")

for bid in ["clw4HM0n4XmE", "p_9bATGHE11b", "qDIppkGyZkFL", "auN_eJvOoZN_"]:
    m = re.search(
        rf'data-brz-custom-id="{bid}"[^>]*>.*?data-brz-translate-text="1">(.*?)</div>',
        text,
        re.S,
    )
    if m:
        plain = re.sub(r"<[^>]+>", " ", m.group(1))
        print(f"{bid}: {' '.join(plain.split())[:220]}")
