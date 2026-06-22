#!/usr/bin/env python3
"""Find which audited pages link to /sermones/ and /articulos/."""
import json
import re

d = json.load(open("/tmp/ibvp-full-audit.json", encoding="utf-8"))
targets = {"/sermones/", "/articulos/"}
for t in sorted(targets):
    print(f"\n=== Enlaces HACIA {t} ===")
    found = []
    for page in d["pages"]:
        for link in page.get("links", []):
            if t in link or link.rstrip("/").endswith(t.rstrip("/")):
                found.append((page["path"], link))
    if not found:
        print("  (ninguno en páginas auditadas)")
    for path, link in found:
        print(f"  desde {path} -> {link}")
