#!/usr/bin/env python3
import re
from pathlib import Path

text = (Path(__file__).resolve().parents[1] / "backups" / "lab-gerar_wp-2026-06-17.sql").read_text(
    encoding="utf-8", errors="replace"
)

# postmeta rows mentioning brizy-project
hits = 0
for m in re.finditer(r"brizy-project", text):
    hits += 1
print("brizy-project mentions", hits)

for m in re.finditer(r".{0,200}brizy-project.{0,600}", text):
    chunk = m.group(0)
    if "forms" in chunk or "emailTo" in chunk or "integrations" in chunk:
        safe = chunk.encode("ascii", "backslashreplace").decode("ascii")
        print("---")
        print(safe[:700])
        break

# Search 'forms'; in serialized php near project
for m in re.finditer(r"forms.{0,300}integrations", text):
    safe = m.group(0).encode("ascii", "backslashreplace").decode("ascii")
    if "email" in safe.lower() or "wordpress" in safe.lower():
        print("forms_integrations_snip", safe[:500])
        break
else:
    print("no forms+integrations snippet with email")
