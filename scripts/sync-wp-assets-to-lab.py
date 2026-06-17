#!/usr/bin/env python3
"""Descarga tema/plugin FTP y sube al lab (reanuda archivos existentes)."""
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


def wp_folder(kind: str) -> str:
    return "plugins" if kind == "plugin" else "themes"


def local_path(kind: str, name: str) -> Path:
    return BACKUP / "wp-content" / wp_folder(kind) / name


def remote_path(kind: str, name: str) -> str:
    return f"/var/www/html/wp-content/{wp_folder(kind)}/{name}"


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
            for attempt in range(3):
                try:
                    with open(lpath, "wb") as f:
                        ftp.retrbinary(f"RETR {name}", f.write)
                    stats["files"] += 1
                    stats["bytes"] += size
                    break
                except Exception:
                    if attempt == 2:
                        raise
                    ftp.voidcmd("NOOP")


def upload_dir(local: Path, remote: str) -> None:
    compute = json.loads(COMPUTE.read_text(encoding="utf-8-sig"))
    pem = compute["key_pem"]
    ip = compute["instance"]["public_ip"]
    user = compute["instance"]["ssh_user"]
    import tempfile
    archive = Path(tempfile.gettempdir()) / f"gerar-{local.name}.tar.gz"
    if archive.exists():
        archive.unlink()
    import tarfile
    with tarfile.open(archive, "w:gz") as tar:
        tar.add(local, arcname=local.name)
    subprocess.run(
        ["scp", "-i", pem, "-o", "StrictHostKeyChecking=no", str(archive), f"{user}@{ip}:/tmp/{archive.name}"],
        check=True,
    )
    parent = remote.rsplit("/", 1)[0]
    name = local.name
    subprocess.run(
        [
            "ssh", "-i", pem, "-o", "StrictHostKeyChecking=no", f"{user}@{ip}",
            f"sudo mkdir -p {parent} && sudo rm -rf {remote} && "
            f"sudo tar -xzf /tmp/{archive.name} -C {parent} && "
            f"sudo chown -R www-data:www-data {remote} && rm -f /tmp/{archive.name}",
        ],
        check=True,
    )
    archive.unlink(missing_ok=True)


def fetch(kind: str, name: str) -> None:
    creds = json.loads(CREDS.read_text(encoding="utf-8"))
    base = creds.get("remote_dir", "public_html")
    remote_root = f"{base}/wp-content/{wp_folder(kind)}"
    local = local_path(kind, name)
    ftp = FTP(creds["ftp_host"], timeout=300)
    ftp.login(creds["ftp_user"], creds["ftp_password"])
    ftp.cwd(f"{remote_root}/{name}")
    stats = {"files": 0, "bytes": 0, "skip": 0}
    print(f"download {kind}/{name}")
    download_tree(ftp, local, stats)
    ftp.quit()
    print(f"  new={stats['files']} skip={stats['skip']}")
    upload_dir(local, remote_path(kind, name))
    print(f"  uploaded {kind}/{name}")


def main() -> None:
    items = sys.argv[1:] or ["theme:nivaro", "plugin:brizy-pro"]
    for item in items:
        kind, name = item.split(":", 1)
        fetch(kind, name)


if __name__ == "__main__":
    main()
