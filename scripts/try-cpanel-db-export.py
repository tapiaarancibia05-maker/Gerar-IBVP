#!/usr/bin/env python3
"""Intenta exportar BD via cPanel UAPI (mismas credenciales que FTP)."""
from __future__ import annotations

import json
import re
import ssl
import sys
import urllib.error
import urllib.request
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
CREDS = ROOT / "credentials.local.json"
OUT = ROOT / "backups" / "production-dump.sql"


def api_url(host: str, path: str) -> str:
    base = host.rstrip("/")
    if not base.startswith("http"):
        base = f"https://{base}"
    return f"{base}:2083{path}"


def cpanel_get(url: str, user: str, password: str) -> str:
    ctx = ssl.create_default_context()
    ctx.check_hostname = False
    ctx.verify_mode = ssl.CERT_NONE
    req = urllib.request.Request(url)
    token = f"{user}:{password}".encode()
    import base64

    req.add_header("Authorization", "Basic " + base64.b64encode(token).decode())
    with urllib.request.urlopen(req, context=ctx, timeout=120) as resp:
        return resp.read().decode("utf-8", errors="replace")


def main() -> None:
    data = json.loads(CREDS.read_text(encoding="utf-8"))
    user = data["ftp_user"]
    password = data["ftp_password"]
    host = data.get("cpanel_url", f"https://{data['ftp_host']}").replace("/login/", "").rstrip("/")

    wp_cfg = ROOT / "backups" / "wp-config-production.php"
    if not wp_cfg.exists():
        raise SystemExit("Ejecute primero fetch-wp-config-ftp.py")

    text = wp_cfg.read_text(encoding="utf-8", errors="replace")
    m = re.search(r"define\s*\(\s*'DB_NAME'\s*,\s*'([^']*)'", text)
    db_name = m.group(1) if m else "iglesi22_prod_ibvalparaiso"

    attempts = [
        f"/execute/Backup/list_user_backups",
        f"/execute/Mysql/list_databases",
        f"/download?skip=0&file=%2Fbackup%2F{db_name}.sql.gz",
    ]

    for path in attempts:
        url = api_url(host, path)
        print(f"GET {url}")
        try:
            body = cpanel_get(url, user, password)
            print(body[:500])
            if "dump" in body.lower() or body.strip().startswith("{"):
                (ROOT / "backups" / "cpanel-api-response.json").write_text(body, encoding="utf-8")
        except urllib.error.HTTPError as exc:
            print(f"  HTTP {exc.code}: {exc.reason}")
        except Exception as exc:
            print(f"  error: {exc}")

    print("\nSi UAPI no exporta, use phpMyAdmin manual o habilite MySQL remoto para el EC2.")


if __name__ == "__main__":
    main()
