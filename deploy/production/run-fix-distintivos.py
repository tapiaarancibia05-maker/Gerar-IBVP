#!/usr/bin/env python3
"""Sube y ejecuta fix-distintivos-web.php en producción."""
import json
import secrets
import urllib.request
from ftplib import FTP
from io import BytesIO
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
PROD = Path(__file__).resolve().parent
CREDS = ROOT / "credentials.local.json"

token = secrets.token_hex(16)
creds = json.loads(CREDS.read_text(encoding="utf-8"))
php = (PROD / "fix-distintivos-web.php").read_text(encoding="utf-8").replace("__TOKEN__", token)

with FTP(creds["ftp_host"]) as ftp:
    ftp.login(creds["ftp_user"], creds["ftp_password"])
    ftp.cwd("/public_html")
    ftp.storbinary("STOR fix-distintivos-web.php", BytesIO(php.encode("utf-8")))

url = f"https://iglesiabiblicadevalparaiso.org/fix-distintivos-web.php?k={token}"
req = urllib.request.Request(url, headers={"User-Agent": "Mozilla/5.0 Chrome/120"})
with urllib.request.urlopen(req, timeout=300) as r:
    print(r.read().decode("utf-8", errors="replace"))
