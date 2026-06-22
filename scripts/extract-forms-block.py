#!/usr/bin/env python3
import re
from pathlib import Path

text = (Path(__file__).resolve().parents[1] / "backups" / "lab-gerar_wp-2026-06-17.sql").read_text(
    encoding="utf-8", errors="replace"
)

idx = text.find('forms";a:3:{')
if idx == -1:
    idx = text.find('forms";a:')
chunk = text[idx : idx + 8000] if idx != -1 else ""
out = Path(__file__).resolve().parents[1] / "backups" / "forms-block.txt"
out.write_text(chunk, encoding="utf-8")
print("len", len(chunk))

emails = re.findall(r's:7:"emailTo";s:\d+:"([^"]*)"', chunk)
print("emailTo in block", emails)
ids = re.findall(r's:2:"id";s:\d+:"([^"]+)"', chunk)
print("integration ids", ids[:20])
form_ids = re.findall(r's:2:"id";s:10:"([A-Za-z0-9_]{10,14})"', chunk)
print("possible form ids", form_ids)
