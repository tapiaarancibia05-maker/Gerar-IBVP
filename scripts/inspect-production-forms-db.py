#!/usr/bin/env python3
"""Consulta BD producción: formularios Brizy, plugins correo, admin_email."""
from __future__ import annotations

import json
import re
import sys
from pathlib import Path

try:
    import pymysql
except ImportError:
    sys.exit("pip install pymysql")

ROOT = Path(__file__).resolve().parents[1]
WPCONFIG = ROOT / "backups" / "wp-config-production.php"
CREDS = ROOT / "credentials.local.json"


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


def main() -> None:
    wp = parse_wp()
    creds = json.loads(CREDS.read_text(encoding="utf-8"))
    p = wp["prefix"]
    hosts = [creds.get("ftp_host"), "162.241.62.4", "localhost"]

    conn = None
    used = None
    for h in dict.fromkeys(hosts):
        if not h:
            continue
        try:
            conn = pymysql.connect(
                host=h,
                user=wp["DB_USER"],
                password=wp["DB_PASSWORD"],
                database=wp["DB_NAME"],
                connect_timeout=25,
                charset="utf8mb4",
            )
            used = h
            break
        except Exception as exc:
            print(f"FAIL {h}: {exc}")

    if not conn:
        sys.exit(1)

    print(f"Conectado MySQL producción ({used})\n")
    cur = conn.cursor()

    cur.execute(
        f"SELECT option_name, option_value FROM {p}options "
        "WHERE option_name IN ('admin_email','siteurl','active_plugins')"
    )
    opts = dict(cur.fetchall())
    print("admin_email:", opts.get("admin_email"))
    print("siteurl:", opts.get("siteurl"))

    active = opts.get("active_plugins", "")
    mail_plugins = []
    for token in ("wp-mail-smtp", "post-smtp", "easy-wp-smtp", "fluent-smtp", "smtp-mail"):
        if token in active:
            mail_plugins.append(token)
    print("plugins correo activos:", ", ".join(mail_plugins) if mail_plugins else "(ninguno)")

    cur.execute(
        f"SELECT option_name, LEFT(option_value, 100) FROM {p}options "
        "WHERE option_name LIKE 'wp_mail_smtp%' LIMIT 10"
    )
    smtp_opts = cur.fetchall()
    print("opciones wp_mail_smtp:", len(smtp_opts))
    for name, val in smtp_opts[:5]:
        print(f"  {name}: {val[:80]}...")

    print("\n--- Proyectos Brizy con formularios ---")
    cur.execute(
        f"SELECT post_id, LENGTH(meta_value) FROM {p}postmeta "
        "WHERE meta_key='brizy-project' AND meta_value LIKE '%forms%' "
        "ORDER BY post_id DESC LIMIT 10"
    )
    for post_id, length in cur.fetchall():
        print(f"  project post_id={post_id} meta_len={length}")

    cur.execute(
        f"SELECT post_id, meta_value FROM {p}postmeta "
        "WHERE meta_key='brizy-project' AND meta_value LIKE '%bMqnwaRe8URe%' "
        "ORDER BY post_id DESC LIMIT 1"
    )
    row = cur.fetchone()
    if not row:
        print("\nForm bMqnwaRe8URe: NO en meta brizy-project")
    else:
        post_id, meta = row
        print(f"\nForm bMqnwaRe8URe en project post_id={post_id}")
        for email in (
            "jpsepulvedaf@gmail.com",
            "iglesiabiblicavalpo@gmail.com",
            "rodrigoavilaleal@gmail.com",
            "tapia.arancibia05@gmail.com",
        ):
            print(f"  {email}: {'SI' if email in meta else 'no'}")
        print(f"  contiene 'emailTo': {'SI' if 'emailTo' in meta else 'no'}")
        print(f"  contiene 'integrations': {'SI' if 'integrations' in meta else 'no'}")
        # crude count forms
        print(f"  ocurrencias bMqnwaRe8URe: {meta.count('bMqnwaRe8URe')}")

    conn.close()


if __name__ == "__main__":
    main()
