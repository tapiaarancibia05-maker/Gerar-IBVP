#!/usr/bin/env python3
"""Descarga wp-config.php y lista posibles backups SQL en FTP."""
from __future__ import annotations

import json
import re
import sys
from ftplib import FTP
from io import BytesIO
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
CREDS = ROOT / "credentials.local.json"


def main() -> None:
    data = json.loads(CREDS.read_text(encoding="utf-8"))
    ftp = FTP(data["ftp_host"], timeout=120)
    ftp.login(data["ftp_user"], data["ftp_password"])
    ftp.cwd(data.get("remote_dir", "public_html"))

    buf = BytesIO()
    ftp.retrbinary("RETR wp-config.php", buf.write)
    text = buf.getvalue().decode("utf-8", errors="replace")
    out = ROOT / "backups" / "wp-config-production.php"
    out.parent.mkdir(parents=True, exist_ok=True)
    out.write_text(text, encoding="utf-8")
    print(f"Guardado: {out}")

    for key in ("DB_NAME", "DB_USER", "DB_HOST", "table_prefix"):
        m = re.search(r"define\s*\(\s*'" + key + r"'\s*,\s*'([^']*)'", text)
        print(f"{key}={m.group(1) if m else '?'}")

    sql_names: list[str] = []

    def scan() -> None:
        for name, facts in ftp.mlsd():
            if name in (".", ".."):
                continue
            if facts.get("type") == "dir":
                if name in ("wp-admin", "wp-includes"):
                    continue
                try:
                    ftp.cwd(name)
                    scan()
                    ftp.cwd("..")
                except Exception:
                    pass
            elif name.lower().endswith((".sql", ".sql.gz", ".zip")):
                sql_names.append(name)

    try:
        scan()
    except Exception as exc:
        print(f"scan error: {exc}", file=sys.stderr)

    if sql_names:
        print("SQL/ZIP encontrados:", ", ".join(sorted(set(sql_names))[:20]))
    else:
        print("No hay dumps SQL en public_html (recursivo limitado)")


if __name__ == "__main__":
    main()
