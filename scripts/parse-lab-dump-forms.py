#!/usr/bin/env python3
from pathlib import Path
import re

p = Path(__file__).resolve().parents[1] / "backups" / "lab-gerar_wp-2026-06-17.sql"
text = p.read_text(encoding="utf-8", errors="replace")
print("size_mb", round(len(text) / 1024 / 1024, 1))
for pat in [
    "emailTo",
    "bMqnwaRe8URe",
    "jpsepulvedaf@gmail.com",
    "iglesiabiblicavalpo@gmail.com",
    "wp-mail-smtp",
    "SMTP connect() failed",
]:
    print(pat, text.count(pat))

idx = text.find("emailTo")
print("emailTo_snip", text[idx : idx + 400] if idx != -1 else "none")

for pat in ["admin_email", "rodrigoavilaleal", "iglesiabiblicavalpo"]:
    i = text.find(pat)
    if i != -1:
        print(pat, text[i : i + 120].replace("\n", " "))
