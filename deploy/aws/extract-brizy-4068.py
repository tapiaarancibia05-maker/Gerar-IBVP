#!/usr/bin/env python3
"""Extrae meta brizy de post 4068 desde dump SQL del lab."""
from pathlib import Path
import re

sql = Path(__file__).resolve().parents[2] / "backups" / "lab-gerar_wp-2026-06-17.sql"
text = sql.read_text(encoding="utf-8", errors="replace")

# Row: (meta_id,4068,'brizy','serialized...')
m = re.search(r"\(\d+,4068,'brizy','((?:\\'|[^'])*)'\)", text)
if not m:
    raise SystemExit("brizy meta for 4068 not found")

value = m.group(1).replace("\\'", "'").replace("\\\\", "\\")
out = Path(__file__).resolve().parent / "restore-brizy-4068.ser"
out.write_text(value, encoding="utf-8")
print(f"saved {out} ({len(value)} bytes)")

# quick verify
print("minnesota=", value.count("Vivimos en Chile durante un año"))
print("qDI=", "qDIppkGyZkFL" in value)
