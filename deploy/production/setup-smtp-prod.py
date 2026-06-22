#!/usr/bin/env python3
"""Sube ibvp-smtp-secrets.php a producción (Gmail App Password)."""
from __future__ import annotations

import json
import os
import sys
from ftplib import FTP
from io import BytesIO
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
CREDS = ROOT / "credentials.local.json"


def main() -> int:
    if not CREDS.exists():
        print("Falta credentials.local.json")
        return 1

    creds = json.loads(CREDS.read_text(encoding="utf-8"))
    user = creds.get("smtp_user") or creds.get("contact_email") or "tapia.arancibia05@gmail.com"
    password = (
        creds.get("smtp_app_password")
        or creds.get("smtp_pass")
        or os.environ.get("IBVP_SMTP_APP_PASSWORD")
        or ""
    )
    if not password:
        print(
            "Falta contraseña SMTP. Agrega a credentials.local.json:\n"
            '  "smtp_user": "tapia.arancibia05@gmail.com",\n'
            '  "smtp_app_password": "xxxx xxxx xxxx xxxx"\n'
            "O exporta IBVP_SMTP_APP_PASSWORD y vuelve a ejecutar."
        )
        return 1

    contact_to = creds.get("contact_email", user)
    from_name = creds.get("smtp_from_name", "Iglesia Bíblica de Valparaíso")

    php = f"""<?php
define('IBVP_SMTP_HOST', 'smtp.gmail.com');
define('IBVP_SMTP_PORT', 587);
define('IBVP_SMTP_SECURE', 'tls');
define('IBVP_SMTP_USER', {json.dumps(user)});
define('IBVP_SMTP_PASS', {json.dumps(password)});
define('IBVP_SMTP_FROM', {json.dumps(user)});
define('IBVP_SMTP_FROM_NAME', {json.dumps(from_name)});
define('IBVP_CONTACT_EMAIL_TO', {json.dumps(contact_to)});
"""

    with FTP(creds["ftp_host"]) as ftp:
        ftp.login(creds["ftp_user"], creds["ftp_password"])
        ftp.cwd("/public_html/wp-content/mu-plugins")
        ftp.storbinary("STOR ibvp-smtp-secrets.php", BytesIO(php.encode("utf-8")))
        print(f"OK: ibvp-smtp-secrets.php subido (user={user}, to={contact_to})")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
