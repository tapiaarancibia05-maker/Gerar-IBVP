#!/usr/bin/env python3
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
PLUGINS = ["brizy-pro"]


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
            with open(lpath, "wb") as f:
                ftp.retrbinary(f"RETR {name}", f.write)
            stats["files"] += 1
            stats["bytes"] += size


def upload_plugin(plugin: str) -> None:
    compute = json.loads(COMPUTE.read_text(encoding="utf-8-sig"))
    pem, ip, user = compute["key_pem"], compute["instance"]["public_ip"], compute["instance"]["ssh_user"]
    local = BACKUP / "wp-content" / "plugins" / plugin
    subprocess.run(["scp", "-r", "-i", pem, "-o", "StrictHostKeyChecking=no", str(local), f"{user}@{ip}:/tmp/{plugin}"], check=True)
    subprocess.run([
        "ssh", "-i", pem, "-o", "StrictHostKeyChecking=no", f"{user}@{ip}",
        f"sudo rm -rf /var/www/html/wp-content/plugins/{plugin} && "
        f"sudo mv /tmp/{plugin} /var/www/html/wp-content/plugins/{plugin} && "
        f"sudo chown -R www-data:www-data /var/www/html/wp-content/plugins/{plugin}",
    ], check=True)


def main() -> None:
    targets = sys.argv[1:] or PLUGINS
    creds = json.loads(CREDS.read_text(encoding="utf-8"))
    ftp = FTP(creds["ftp_host"], timeout=180)
    ftp.login(creds["ftp_user"], creds["ftp_password"])
    ftp.cwd(f"{creds.get('remote_dir', 'public_html')}/wp-content/plugins")

    for plugin in targets:
        print(f"download {plugin} ...")
        stats = {"files": 0, "bytes": 0, "skip": 0}
        ftp.cwd(plugin)
        download_tree(ftp, BACKUP / "wp-content" / "plugins" / plugin, stats)
        ftp.cwd("..")
        print(f"  files={stats['files']} skip={stats['skip']}")
        upload_plugin(plugin)
        print(f"  uploaded {plugin}")

    ftp.quit()


if __name__ == "__main__":
    main()
