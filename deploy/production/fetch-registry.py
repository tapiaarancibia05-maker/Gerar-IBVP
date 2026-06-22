#!/usr/bin/env python3
"""Descarga Registry.php de produccion para inspeccion."""
import json
from ftplib import FTP
from io import BytesIO
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
CREDS = ROOT / "credentials.local.json"
OUT = ROOT / "deploy" / "production" / "registry-production-snippet.txt"

data = json.loads(CREDS.read_text(encoding="utf-8"))
remote = "wp-content/plugins/brizy/vendor/bagrinsergiu/content-placeholder/lib/Registry.php"
with FTP(data["ftp_host"]) as ftp:
    ftp.login(data["ftp_user"], data["ftp_password"])
    ftp.cwd("/")
    ftp.cwd(data.get("remote_dir", "public_html"))
    buf = BytesIO()
    ftp.retrbinary(f"RETR {remote}", buf.write)
text = buf.getvalue().decode("utf-8", errors="replace")
# extract registerPlaceholder and getPlaceholderSupportingName sections
for needle in ["registerPlaceholder", "wildcardPlaceholders", "getPlaceholderSupportingName"]:
    idx = text.find(needle)
    if idx >= 0:
        snippet = text[max(0, idx - 200) : idx + 600]
        OUT.write_text(OUT.read_text(encoding="utf-8") + f"\n=== {needle} ===\n{snippet}\n" if OUT.exists() else f"=== {needle} ===\n{snippet}\n", encoding="utf-8")
print("saved", OUT, "len", len(text))
print("has wildcard:", "wildcardPlaceholders" in text)
