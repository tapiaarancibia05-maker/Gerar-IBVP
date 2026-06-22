#!/usr/bin/env python3
import re
from pathlib import Path

text = (Path(__file__).resolve().parents[1] / "backups" / "lab-gerar_wp-2026-06-17.sql").read_text(
    encoding="utf-8", errors="replace"
)

# Find contexts with form id
for m in re.finditer(r"bMqnwaRe8URe.{0,800}", text):
    chunk = m.group(0)
    emails = re.findall(r"emailTo[^a-zA-Z0-9@]*([a-zA-Z0-9._%+-]+@gmail\.com)", chunk)
    print("--- context ---")
    print("emails_near_form", emails or "(none parsed)")
    if "integrations" in chunk:
        print("has_integrations=yes")
    if "completed" in chunk:
        print("has_completed=yes")

# All distinct emailTo targets in dump
targets2 = set(re.findall(r'emailTo.{0,20}([a-zA-Z0-9._%+-]+@gmail\.com)', text))
print("\nunique emailTo gmail:", sorted(targets2))

# active plugins snippet
m = re.search(r"active_plugins.{0,500}", text)
if m:
    snip = m.group(0)
    print("\nactive_plugins_has_mail", "mail" in snip.lower() or "smtp" in snip.lower())
