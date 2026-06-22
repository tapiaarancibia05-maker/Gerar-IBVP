#!/usr/bin/env python3
import re
from pathlib import Path

text = (Path(__file__).resolve().parents[1] / "backups" / "lab-gerar_wp-2026-06-17.sql").read_text(
    encoding="utf-8", errors="replace"
)

# PHP serialized-ish: s:7:"emailTo";s:NN:"email@..."
pairs = re.findall(r's:7:"emailTo";s:\d+:"([^"]+)"', text)
from collections import Counter
c = Counter(pairs)
print("emailTo serialized values:")
for email, n in c.most_common():
    print(f"  {email}: {n}")

# integrations id wordpress
wp_int = len(re.findall(r's:2:"id";s:9:"wordpress"', text))
smtp_int = len(re.findall(r'smtp', text, re.I))
print("wordpress integrations", wp_int)
print("smtp mentions", smtp_int)

# admin email option
m = re.search(r"'admin_email','([^']+)'", text)
print("admin_email", m.group(1) if m else "?")
