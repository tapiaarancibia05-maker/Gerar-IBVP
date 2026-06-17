#!/usr/bin/env python3
"""Sincroniza carpeta bajo wp-content (p.ej. uploads/brizy) al lab."""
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


def download_tree(ftp: FTP, local: Path, stats: dict) -> None:
    local.mkdir(parents=True, exist_ok=True)
    for name, facts in ftp.mlsd():
        if name in (".", ".."):
            continue
        lpath = local / name
        if facts.get("type") == "dir":
            ftp.cwd(name)
            download_tree(ftp, lpath, stats)
            ftp.cwd("..")
        else:
            size = int(facts.get("size", 0))
            if lpath.exists() and size and lpath.stat().st_size == size:
                stats["skip"] += 1
                continue
            for attempt in range(5):
                try:
                    with open(lpath, "wb") as f:
                        ftp.retrbinary(f"RETR {name}", f.write)
                    stats["files"] += 1
                    stats["bytes"] += size
                    break
                except Exception:
                    if attempt == 4:
                        raise
                    try:
                        ftp.voidcmd("NOOP")
                    except Exception:
                        pass


def upload_tree(local: Path, remote: str) -> None:
    compute = json.loads(COMPUTE.read_text(encoding="utf-8-sig"))
    pem, ip, user = compute["key_pem"], compute["instance"]["public_ip"], compute["instance"]["ssh_user"]
    name = local.name.replace("/", "_") or "brizy_upload"
    subprocess.run(
        ["scp", "-r", "-i", pem, "-o", "StrictHostKeyChecking=no", str(local), f"{user}@{ip}:/tmp/{name}"],
        check=True,
    )
    subprocess.run(
        [
            "ssh", "-i", pem, "-o", "StrictHostKeyChecking=no", f"{user}@{ip}",
            f"sudo mkdir -p $(dirname {remote}) && sudo rm -rf {remote} && "
            f"sudo mv /tmp/{name} {remote} && sudo chown -R www-data:www-data {remote}",
        ],
        check=True,
    )


def main() -> None:
    rel = sys.argv[1] if len(sys.argv) > 1 else "uploads/brizy"
    creds = json.loads(CREDS.read_text(encoding="utf-8"))
    base = creds.get("remote_dir", "public_html")
    ftp = FTP(creds["ftp_host"], timeout=300)
    ftp.login(creds["ftp_user"], creds["ftp_password"])
    ftp.cwd(f"{base}/wp-content/{rel}")
    local = BACKUP / "wp-content" / rel.replace("/", "\\").replace("\\", "/")
    if sys.platform == "win32":
        local = BACKUP / "wp-content" / Path(rel)
    stats = {"files": 0, "bytes": 0, "skip": 0}
    print(f"FTP download wp-content/{rel}")
    download_tree(ftp, local, stats)
    ftp.quit()
    print(f"  new={stats['files']} skip={stats['skip']} bytes={stats['bytes']}")
    remote = f"/var/www/html/wp-content/{rel}"
    print(f"upload -> {remote}")
    upload_tree(local, remote)
    print("done")


if __name__ == "__main__":
    main()
