#!/usr/bin/env python3
"""Actualiza destino del formulario CONTACTAR en producción (sin tocar SMTP)."""
from __future__ import annotations

import json
import re
from ftplib import FTP
from io import BytesIO
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
CREDS = ROOT / "credentials.local.json"
PASS_FILE = ROOT / "backups" / "ibvp-formularios-mail-password.txt"
DOMAIN = "iglesiabiblicadevalparaiso.org"
MAIL_USER = f"formularios@{DOMAIN}"
CONTACT_TO = "iglesiabiblicavalpo@gmail.com"


def read_mail_password() -> str:
    if PASS_FILE.exists():
        text = PASS_FILE.read_text(encoding="utf-8")
        m = re.search(r"Password:\s*(\S+)", text)
        if m:
            return m.group(1)
    raise SystemExit(f"Falta password SMTP en {PASS_FILE}")


def main() -> int:
    creds = json.loads(CREDS.read_text(encoding="utf-8"))
    mail_pass = read_mail_password()
    php = f"""<?php
define('IBVP_SMTP_HOST', 'mail.{DOMAIN}');
define('IBVP_SMTP_PORT', 587);
define('IBVP_SMTP_SECURE', 'tls');
define('IBVP_SMTP_USER', {json.dumps(MAIL_USER)});
define('IBVP_SMTP_PASS', {json.dumps(mail_pass)});
define('IBVP_SMTP_FROM', {json.dumps(MAIL_USER)});
define('IBVP_SMTP_FROM_NAME', 'Iglesia Bíblica de Valparaíso');
define('IBVP_CONTACT_EMAIL_TO', {json.dumps(CONTACT_TO)});
"""
    with FTP(creds["ftp_host"]) as ftp:
        ftp.login(creds["ftp_user"], creds["ftp_password"])
        ftp.cwd("/public_html/wp-content/mu-plugins")
        ftp.storbinary("STOR ibvp-smtp-secrets.php", BytesIO(php.encode("utf-8")))
        with (ROOT / "deploy/wordpress/mu-plugins/ibvp-contact-forms.php").open("rb") as f:
            ftp.storbinary("STOR ibvp-contact-forms.php", f)
    print(f"OK: formularios -> {CONTACT_TO}")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
