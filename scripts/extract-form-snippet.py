#!/usr/bin/env python3
from pathlib import Path

text = (Path(__file__).resolve().parents[1] / "backups" / "lab-gerar_wp-2026-06-17.sql").read_text(
    encoding="utf-8", errors="replace"
)
idx = text.find("bMqnwaRe8URe")
out = Path(__file__).resolve().parents[1] / "backups" / "form-snippet.txt"
if idx == -1:
    out.write_text("not found", encoding="utf-8")
else:
    out.write_text(text[max(0, idx - 500) : idx + 1500], encoding="utf-8")
print("written", out, "idx", idx)
