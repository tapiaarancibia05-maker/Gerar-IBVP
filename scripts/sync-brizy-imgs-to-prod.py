#!/usr/bin/env python3
"""Sube imágenes Brizy clave del lab AWS a producción (FTP)."""
from __future__ import annotations

import json
import subprocess
import tempfile
from ftplib import FTP
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
CREDS = ROOT / "credentials.local.json"
PEM = ROOT / "deploy" / "aws" / "created" / "gerar-ibvp-lab.pem"
LAB = "ubuntu@98.93.93.128"

IMAGES = [
    "reunion-570x380x0x124x570x256x1781664712.jpg",
    "oracion-578x385x0x64x578x258x1781664695.jpg",
    "pastor-rodrigo-305x345x0x11x305x165x1721876976.png",
]


def main() -> int:
    creds = json.loads(CREDS.read_text(encoding="utf-8"))
    tmp = Path(tempfile.mkdtemp(prefix="ibvp-imgs-"))
    for name in IMAGES:
        remote = f"/var/www/html/wp-content/uploads/brizy/imgs/{name}"
        local = tmp / name
        subprocess.run(
            [
                "scp",
                "-i",
                str(PEM),
                "-o",
                "StrictHostKeyChecking=no",
                f"{LAB}:{remote}",
                str(local),
            ],
            check=False,
        )
        if not local.exists():
            subprocess.run(
                [
                    "ssh",
                    "-i",
                    str(PEM),
                    "-o",
                    "StrictHostKeyChecking=no",
                    LAB,
                    f"sudo cat {remote}",
                ],
                check=True,
                stdout=local.open("wb"),
            )
        print(f"  got {name} size={local.stat().st_size if local.exists() else 0}")

    with FTP(creds["ftp_host"]) as ftp:
        ftp.login(creds["ftp_user"], creds["ftp_password"])
        ftp.cwd("/public_html/wp-content/uploads/brizy")
        try:
            ftp.cwd("imgs")
        except Exception:
            ftp.mkd("imgs")
            ftp.cwd("imgs")
        for name in IMAGES:
            local = tmp / name
            if not local.exists() or local.stat().st_size == 0:
                print(f"  SKIP missing {name}")
                continue
            with local.open("rb") as f:
                ftp.storbinary(f"STOR {name}", f)
            print(f"  PUT {name}")

    print("OK: imágenes subidas")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
