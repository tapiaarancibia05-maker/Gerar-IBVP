#!/usr/bin/env python3
import json
import re
from pathlib import Path

text = (Path(__file__).resolve().parents[1] / "backups" / "lab-gerar_wp-2026-06-17.sql").read_text(
    encoding="utf-8", errors="replace"
)

# JSON style in brizy meta
for m in re.finditer(r'"emailTo"\s*:\s*"([^"]+)"', text):
    print("json emailTo", m.group(1))

# accounts with smtp in brizy
for m in re.finditer(r'"host"\s*:\s*"([^"]+)"', text):
    host = m.group(1)
    if "smtp" in host.lower() or "mail" in host.lower():
        print("smtp host", host)

# form ids present
for fid in ["mLdb1yRrcjF0", "guYUqsz53s2L", "bMqnwaRe8URe", "vDng_kiS1W1F"]:
    print(fid, text.count(fid))

# brizy form entries table?
if "brizy_form_entry" in text:
    print("has form entries table yes")
else:
    print("has form entries table no")
