#!/usr/bin/env python3
"""Exporta Brizy 5673 del lab AWS e importa en producción (HostGator web)."""
from __future__ import annotations

import json
import secrets
import subprocess
import urllib.request
from ftplib import FTP
from io import BytesIO
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
PROD = Path(__file__).resolve().parent
CREDS = ROOT / "credentials.local.json"
PEM = ROOT / "deploy" / "aws" / "created" / "gerar-ibvp-lab.pem"
LAB = "ubuntu@98.93.93.128"
EXPORT_PHP = ROOT / "deploy" / "aws" / "export-brizy-page.php"
LOCAL_JSON = PROD / "brizy-5673-lab-export.json"


def export_from_lab() -> None:
    subprocess.run(
        [
            "scp",
            "-i",
            str(PEM),
            "-o",
            "StrictHostKeyChecking=no",
            str(EXPORT_PHP),
            f"{LAB}:/tmp/export-brizy-page.php",
        ],
        check=True,
    )
    out = subprocess.check_output(
        [
            "ssh",
            "-i",
            str(PEM),
            "-o",
            "StrictHostKeyChecking=no",
            LAB,
            "sudo php /tmp/export-brizy-page.php 5673",
        ],
        text=True,
        encoding="utf-8",
    )
    data = json.loads(out)
    LOCAL_JSON.write_text(json.dumps(data, ensure_ascii=False), encoding="utf-8")
    brizy_len = len(data.get("meta", {}).get("brizy", ""))
    print(f"Lab export OK: brizy b64 len={brizy_len}, keys={len(data.get('meta', {}))}")


def restore_production() -> str:
    token = secrets.token_hex(16)
    creds = json.loads(CREDS.read_text(encoding="utf-8"))
    php = (PROD / "restore-distintivos-web.php").read_text(encoding="utf-8").replace(
        "__TOKEN__", token
    )
    guard = ROOT / "deploy" / "wordpress" / "mu-plugins" / "ibvp-guard-distintivos-brizy.php"

    with FTP(creds["ftp_host"]) as ftp:
        ftp.login(creds["ftp_user"], creds["ftp_password"])
        ftp.cwd("/public_html/wp-content/mu-plugins")
        with guard.open("rb") as f:
            ftp.storbinary("STOR ibvp-guard-distintivos-brizy.php", f)
        print("FTP: guard mu-plugin subido")
        ftp.cwd("/public_html")
        with LOCAL_JSON.open("rb") as f:
            ftp.storbinary("STOR brizy-5673-lab-export.json", f)
        ftp.storbinary("STOR restore-distintivos-web.php", BytesIO(php.encode("utf-8")))
        print("FTP: subidos JSON + restore script")

    url = f"https://iglesiabiblicadevalparaiso.org/restore-distintivos-web.php?k={token}"
    req = urllib.request.Request(url, headers={"User-Agent": "Mozilla/5.0 Chrome/120"})
    with urllib.request.urlopen(req, timeout=300) as resp:
        body = resp.read().decode("utf-8", errors="replace")
    print(body)
    return body


def main() -> int:
    export_from_lab()
    body = restore_production()
    if "compiled_posts_items=" in body:
        import re

        m = re.search(r"compiled_posts_items=(\d+)", body)
        if m and int(m.group(1)) > 0:
            print("\nOK: distintivos restaurado desde lab")
            return 0
    if "getCompiledHtml_len=" in body:
        import re

        m = re.search(r"getCompiledHtml_len=(\d+)", body)
        if m and int(m.group(1)) > 50000:
            print("\nOK: distintivos compilado en servidor")
            return 0


if __name__ == "__main__":
    raise SystemExit(main())
