#!/usr/bin/env python3
"""Descarga plugins faltantes desde FTP produccion al backup local y/o sube al lab."""
from __future__ import annotations

import json
import subprocess
import sys
from ftplib import FTP
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
CREDS = ROOT / "credentials.local.json"
BACKUP = ROOT / "backups" / "2026-06-16-wordpress"
COMPUTE = ROOT / "deploy" / "aws" / "created" / "compute-us-east-1.json"

MISSING = [
    "brizy-pro",
    "classic-editor",
    "duplicate-post",
    "loco-translate",
    "wordfence",
    "wordpress-seo",
]


def download_dir(ftp: FTP, remote: str, local: Path, stats: dict) -> None:
    local.mkdir(parents=True, exist_ok=True)
    ftp.cwd(remote)
    for name, facts in ftp.mlsd():
        if name in (".", ".."):
            continue
        rpath = f"{remote}/{name}"
        lpath = local / name
        if facts.get("type") == "dir":
            download_dir(ftp, rpath, lpath, stats)
            ftp.cwd(remote)
        else:
            size = int(facts.get("size", 0))
            if lpath.exists() and size and lpath.stat().st_size == size:
                stats["skip"] += 1
                continue
            with open(lpath, "wb") as f:
                ftp.retrbinary(f"RETR {name}", f.write)
            stats["files"] += 1
            stats["bytes"] += size
    ftp.cwd("..")


def main() -> None:
    creds = json.loads(CREDS.read_text(encoding="utf-8"))
    ftp = FTP(creds["ftp_host"], timeout=180)
    ftp.login(creds["ftp_user"], creds["ftp_password"])
    base = creds.get("remote_dir", "public_html")
    ftp.cwd(f"{base}/wp-content/plugins")

    stats = {"files": 0, "bytes": 0, "skip": 0}
    for plugin in MISSING:
        local = BACKUP / "wp-content" / "plugins" / plugin
        if local.is_dir() and any(local.iterdir()):
            print(f"skip local exists: {plugin}")
            continue
        print(f"download: {plugin}")
        try:
            download_dir(ftp, plugin, local, stats)
        except Exception as exc:
            print(f"  ERROR {plugin}: {exc}", file=sys.stderr)

    ftp.quit()
    print(f"FTP OK files={stats['files']} skip={stats['skip']} bytes={stats['bytes']}")

    if not COMPUTE.exists():
        return
    compute = json.loads(COMPUTE.read_text(encoding="utf-8-sig"))
    pem = compute["key_pem"]
    ip = compute["instance"]["public_ip"]
    user = compute["instance"]["ssh_user"]

    for plugin in MISSING:
        local = BACKUP / "wp-content" / "plugins" / plugin
        if not local.is_dir():
            continue
        print(f"upload: {plugin}")
        subprocess.run(
            [
                "scp", "-r", "-i", pem, "-o", "StrictHostKeyChecking=no",
                str(local),
                f"{user}@{ip}:/tmp/{plugin}",
            ],
            check=True,
        )
        subprocess.run(
            [
                "ssh", "-i", pem, "-o", "StrictHostKeyChecking=no", f"{user}@{ip}",
                f"sudo rm -rf /var/www/html/wp-content/plugins/{plugin} && "
                f"sudo mv /tmp/{plugin} /var/www/html/wp-content/plugins/{plugin} && "
                f"sudo chown -R www-data:www-data /var/www/html/wp-content/plugins/{plugin}",
            ],
            check=True,
        )
    print("done")


if __name__ == "__main__":
    main()
