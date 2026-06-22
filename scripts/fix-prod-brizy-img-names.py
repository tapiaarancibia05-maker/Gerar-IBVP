#!/usr/bin/env python3
"""Crea en producción los nombres de imagen Brizy que faltan (copia vía FTP)."""
from __future__ import annotations

import json
from ftplib import FTP
from io import BytesIO
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
CREDS = ROOT / "credentials.local.json"

# destino => fuente existente en el mismo directorio imgs/
ALIASES = {
    "reunion-570x380x0x124x570x256x1781664712.jpg": "reunion-428x285x0x94x428x191x1613948987.jpg",
    "oracion-578x385x0x64x578x258x1781664695.jpg": "oracion-860x573x0x80x860x412x1613948987.jpg",
}


def main() -> int:
    creds = json.loads(CREDS.read_text(encoding="utf-8"))
    with FTP(creds["ftp_host"]) as ftp:
        ftp.login(creds["ftp_user"], creds["ftp_password"])
        ftp.cwd("/public_html/wp-content/uploads/brizy/imgs")
        existing = set(ftp.nlst())
        for dest, src in ALIASES.items():
            if dest in existing:
                print(f"  OK exists {dest}")
                continue
            if src not in existing:
                print(f"  FAIL source missing {src}")
                return 1
            buf = BytesIO()
            ftp.retrbinary(f"RETR {src}", buf.write)
            buf.seek(0)
            ftp.storbinary(f"STOR {dest}", buf)
            print(f"  CREATED {dest} <- {src}")
    print("OK")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
