#!/usr/bin/env python3
"""Configura cuenta SMTP en cPanel y sube secrets a producción."""
from __future__ import annotations

import json
import secrets
import ssl
import base64
import urllib.parse
import urllib.request
from ftplib import FTP
from io import BytesIO
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
CREDS = ROOT / "credentials.local.json"
DOMAIN = "iglesiabiblicadevalparaiso.org"
MAIL_USER = f"formularios@{DOMAIN}"


def cpanel_execute(creds: dict, module: str, func: str, params: dict | None = None) -> dict:
    host = creds.get("cpanel_url", f"https://{DOMAIN}").rstrip("/")
    q = urllib.parse.urlencode(params or {})
    url = f"{host}:2083/execute/{module}/{func}" + (f"?{q}" if q else "")
    ctx = ssl.create_default_context()
    ctx.check_hostname = False
    ctx.verify_mode = ssl.CERT_NONE
    req = urllib.request.Request(url)
    auth = f"{creds['ftp_user']}:{creds['ftp_password']}".encode()
    req.add_header("Authorization", "Basic " + base64.b64encode(auth).decode())
    with urllib.request.urlopen(req, context=ctx, timeout=90) as resp:
        return json.loads(resp.read().decode("utf-8", errors="replace"))


def upload_secrets(creds: dict, smtp_user: str, smtp_pass: str, contact_to: str) -> None:
    php = f"""<?php
define('IBVP_SMTP_HOST', 'mail.{DOMAIN}');
define('IBVP_SMTP_PORT', 587);
define('IBVP_SMTP_SECURE', 'tls');
define('IBVP_SMTP_USER', {json.dumps(smtp_user)});
define('IBVP_SMTP_PASS', {json.dumps(smtp_pass)});
define('IBVP_SMTP_FROM', {json.dumps(smtp_user)});
define('IBVP_SMTP_FROM_NAME', 'Iglesia Bíblica de Valparaíso');
define('IBVP_CONTACT_EMAIL_TO', {json.dumps(contact_to)});
"""
    with FTP(creds["ftp_host"]) as ftp:
        ftp.login(creds["ftp_user"], creds["ftp_password"])
        ftp.cwd("/public_html/wp-content/mu-plugins")
        ftp.storbinary("STOR ibvp-smtp-secrets.php", BytesIO(php.encode("utf-8")))


def main() -> int:
    creds = json.loads(CREDS.read_text(encoding="utf-8"))
    contact_to = creds.get("contact_email", "iglesiabiblicavalpo@gmail.com")

    if creds.get("smtp_app_password"):
        user = creds.get("smtp_user", "tapia.arancibia05@gmail.com")
        upload_secrets(creds, user, creds["smtp_app_password"], contact_to)
        print(f"OK Gmail SMTP -> {contact_to}")
        return 0

    mail_pass = secrets.token_urlsafe(16)
    local = ROOT / "backups" / "ibvp-formularios-mail-password.txt"
    local.parent.mkdir(parents=True, exist_ok=True)

    # Crear o actualizar cuenta formularios@dominio
    add = cpanel_execute(
        creds,
        "Email",
        "add_pop",
        {
            "email": "formularios",
            "password": mail_pass,
            "domain": DOMAIN,
            "quota": "250",
        },
    )
    if add.get("status") != 1:
        passwd = cpanel_execute(
            creds,
            "Email",
            "passwd_pop",
            {"email": "formularios", "domain": DOMAIN, "password": mail_pass},
        )
        if passwd.get("status") != 1:
            print("No se pudo crear/actualizar formularios@:", add, passwd)
            return 1
        print("Cuenta formularios@ actualizada (password reset)")
    else:
        print("Cuenta formularios@ creada")

    local.write_text(
        f"SMTP user: {MAIL_USER}\nPassword: {mail_pass}\nGuardado: {local}\n",
        encoding="utf-8",
    )
    upload_secrets(creds, MAIL_USER, mail_pass, contact_to)
    print(f"OK HostGator SMTP ({MAIL_USER}) -> {contact_to}")
    print(f"Password guardada en {local}")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
