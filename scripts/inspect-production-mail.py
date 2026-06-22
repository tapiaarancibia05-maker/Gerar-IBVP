#!/usr/bin/env python3
"""Inspecciona correo y formularios Brizy en producción (MySQL remoto desde lab EC2)."""
from __future__ import annotations

import json
import re
import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
WPCONFIG = ROOT / "backups" / "wp-config-production.php"
CREDS = ROOT / "credentials.local.json"
PEM = ROOT / "deploy" / "aws" / "created" / "gerar-ibvp-lab.pem"
LAB_IP = "98.93.93.128"


def parse_wp() -> dict[str, str]:
    text = WPCONFIG.read_text(encoding="utf-8", errors="replace")
    out: dict[str, str] = {}
    for key in ("DB_NAME", "DB_USER", "DB_PASSWORD"):
        m = re.search(r"define\s*\(\s*'" + key + r"'\s*,\s*'([^']*)'", text)
        if m:
            out[key] = m.group(1)
    m = re.search(r"\$table_prefix\s*=\s*'([^']*)'", text)
    out["prefix"] = m.group(1) if m else "ibv_"
    return out


def ssh_mysql(host: str, wp: dict[str, str], sql: str) -> str:
    db_pass = wp["DB_PASSWORD"].replace("'", "'\\''")
    sql_one = " ".join(sql.split())
    cmd = (
        f"mysql -h {host} -u {wp['DB_USER']} -p'{db_pass}' {wp['DB_NAME']} -N -e \"{sql_one}\""
    )
    proc = subprocess.run(
        ["ssh", "-i", str(PEM), "-o", "StrictHostKeyChecking=no", f"ubuntu@{LAB_IP}", cmd],
        capture_output=True,
        text=True,
        timeout=90,
    )
    if proc.returncode != 0:
        raise RuntimeError(proc.stderr.strip() or proc.stdout.strip())
    return proc.stdout


def main() -> None:
    if not WPCONFIG.exists():
        print("Falta backups/wp-config-production.php — ejecuta fetch-wp-config-ftp.py")
        sys.exit(1)

    creds = json.loads(CREDS.read_text(encoding="utf-8"))
    wp = parse_wp()
    p = wp["prefix"]
    hosts = [creds.get("ftp_host", "iglesiabiblicadevalparaiso.org"), "162.241.62.4", "localhost"]

    ok_host = None
    for host in dict.fromkeys(hosts):
        try:
            out = ssh_mysql(host, wp, "SELECT 1")
            if "1" in out:
                ok_host = host
                break
        except Exception:
            pass

    if not ok_host:
        print("ERROR: no se pudo conectar a MySQL producción desde lab")
        sys.exit(2)

    print(f"=== PRODUCCIÓN MySQL via {ok_host} ===\n")

    for name, val in ssh_mysql(ok_host, wp, f"""
        SELECT option_name, LEFT(option_value, 200)
        FROM {p}options
        WHERE option_name IN ('admin_email','siteurl','home','active_plugins')
        ORDER BY option_name
    """).strip().splitlines():
        print(name)
        if "\t" in name:
            k, v = name.split("\t", 1)
            print(f"  {k} = {v[:180]}")

    print("\n-- Plugins de correo activos --")
    plugins_raw = ssh_mysql(ok_host, wp, f"""
        SELECT option_value FROM {p}options WHERE option_name='active_plugins' LIMIT 1
    """).strip()
    for token in ("mail", "smtp", "postman", "fluent"):
        if token in plugins_raw.lower():
            print(f"  match: {token}")

    print("\n-- Opciones wp-mail-smtp (si existen) --")
    try:
        smtp_opts = ssh_mysql(ok_host, wp, f"""
            SELECT option_name, LEFT(option_value, 120)
            FROM {p}options
            WHERE option_name LIKE 'wp_mail_smtp%' OR option_name LIKE 'smtp%'
            LIMIT 15
        """).strip()
        print(smtp_opts or "  (ninguna)")
    except Exception as exc:
        print(f"  error: {exc}")

    print("\n-- Formularios Brizy en proyecto activo --")
    forms_sql = f"""
        SELECT pm.post_id, LENGTH(pm.meta_value) len
        FROM {p}postmeta pm
        JOIN {p}posts p ON p.ID = pm.post_id
        WHERE pm.meta_key='brizy-project'
          AND pm.meta_value LIKE '%forms%'
          AND pm.meta_value LIKE '%emailTo%'
        ORDER BY pm.post_id DESC
        LIMIT 5
    """
    print(ssh_mysql(ok_host, wp, forms_sql))

    detail = ssh_mysql(ok_host, wp, f"""
        SELECT pm.meta_value
        FROM {p}postmeta pm
        WHERE pm.meta_key='brizy-project'
          AND pm.meta_value LIKE '%bMqnwaRe8URe%'
        ORDER BY pm.post_id DESC
        LIMIT 1
    """).strip()

    if detail:
        for needle in ("bMqnwaRe8URe", "emailTo", "jpsepulvedaf", "iglesiabiblicavalpo"):
            print(f"  contains {needle}: {'yes' if needle in detail else 'no'}")
        for email in ("jpsepulvedaf@gmail.com", "iglesiabiblicavalpo@gmail.com", "rodrigoavilaleal@gmail.com"):
            print(f"  {email}: {'yes' if email in detail else 'no'}")
    else:
        print("  No se encontró meta brizy-project con bMqnwaRe8URe")

    print("\n-- mu-plugins en FTP (lista rápida) --")
    try:
        from ftplib import FTP

        data = json.loads(CREDS.read_text(encoding="utf-8"))
        ftp = FTP(data["ftp_host"], timeout=30)
        ftp.login(data["ftp_user"], data["ftp_password"])
        ftp.cwd(f"{data.get('remote_dir', 'public_html')}/wp-content/mu-plugins")
        names = [n for n, facts in ftp.mlsd() if facts.get("type") == "file"]
        print("  " + ", ".join(sorted(names)) if names else "  (vacío)")
        ftp.quit()
    except Exception as exc:
        print(f"  FTP error: {exc}")


if __name__ == "__main__":
    main()
