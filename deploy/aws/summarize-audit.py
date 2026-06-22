#!/usr/bin/env python3
import json
d = json.load(open("/tmp/ibvp-full-audit.json", encoding="utf-8"))
pages = d["pages"]
print("Total:", len(pages))
clean = [p for p in pages if not p["issues"] and p["status"] == 200]
print("Sin issues técnicos:", len(clean))
for p in clean:
    o = "; ".join(p.get("orthography") or []) or "—"
    print(f"  [{p['status']}] {p['path']}  ortografía: {o}")
print("\nCon issues:")
for p in pages:
    if p["issues"]:
        print(f"  [{p['status']}] {p['path']}: {', '.join(p['issues'])}")
