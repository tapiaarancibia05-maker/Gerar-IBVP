#!/usr/bin/env python3
"""Descarga mirror FTP de public_html para rollback (proyecto Gerar / IBVP)."""
from __future__ import annotations

import argparse
import json
import os
import sys
import time
from ftplib import FTP, error_perm
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
DEFAULT_CREDS = ROOT / "credentials.local.json"


def load_creds(path: Path) -> dict[str, str]:
    if path.exists():
        data = json.loads(path.read_text(encoding="utf-8"))
        return {
            "host": data.get("ftp_host", "iglesiabiblicadevalparaiso.org"),
            "user": data["ftp_user"],
            "password": data["ftp_password"],
            "remote_dir": data.get("remote_dir", "public_html"),
        }
    user = os.getenv("IBVP_FTP_USER", "")
    password = os.getenv("IBVP_FTP_PASSWORD", "")
    if not user or not password:
        raise SystemExit(
            f"Defina {DEFAULT_CREDS} o variables IBVP_FTP_USER / IBVP_FTP_PASSWORD"
        )
    host = os.getenv("IBVP_FTP_HOST", "iglesiabiblicadevalparaiso.org")
    return {"host": host, "user": user, "password": password, "remote_dir": "public_html"}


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
                stats["skipped"] += 1
                continue
            with open(lpath, "wb") as f:
                ftp.retrbinary(f"RETR {name}", f.write)
            stats["files"] += 1
            stats["bytes"] += size
            if stats["files"] % 250 == 0:
                mb = stats["bytes"] // 1024 // 1024
                print(f"  ... {stats['files']} archivos ({mb} MB)")


def redact_wp_config(dest: Path) -> None:
    cfg = dest / "wp-config.php"
    if not cfg.exists():
        return
    text = cfg.read_text(encoding="utf-8", errors="replace")
    lines = []
    for line in text.splitlines():
        if any(k in line for k in ("DB_PASSWORD", "_KEY", "_SALT")):
            key = line.split("(")[0].strip()
            lines.append(f"{key}( '***REDACTED***' );")
        else:
            lines.append(line)
    (dest / "wp-config.php.example").write_text("\n".join(lines) + "\n", encoding="utf-8")


def main() -> None:
    parser = argparse.ArgumentParser(description="Backup FTP public_html IBVP")
    parser.add_argument("--dest", default="", help="Carpeta destino")
    parser.add_argument("--creds", default=str(DEFAULT_CREDS))
    args = parser.parse_args()

    stamp = time.strftime("%Y-%m-%d")
    dest = Path(args.dest) if args.dest else ROOT / "backups" / f"{stamp}-wordpress"
    creds = load_creds(Path(args.creds))

    print(f"=== Backup IBVP -> {dest} ===")
    ftp = FTP(creds["host"], timeout=120)
    ftp.login(creds["user"], creds["password"])
    ftp.cwd(creds["remote_dir"])

    stats = {"files": 0, "bytes": 0, "skipped": 0}
    t0 = time.time()
    download_tree(ftp, dest, stats)
    ftp.quit()

    redact_wp_config(dest)
    manifest = {
        "date": stamp,
        "host": creds["host"],
        "remote_dir": creds["remote_dir"],
        "files_downloaded": stats["files"],
        "bytes": stats["bytes"],
        "skipped_unchanged": stats["skipped"],
        "elapsed_sec": round(time.time() - t0, 1),
        "diagnosis": "Error 500: Brizy 2.7.24 + Brizy Pro 2.4.36 incompatibles",
        "rollback": "Subir esta carpeta a public_html vía FTP o cPanel Administrador de archivos",
    }
    (dest / "BACKUP_MANIFEST.json").write_text(
        json.dumps(manifest, indent=2, ensure_ascii=False), encoding="utf-8"
    )
    print(
        f"OK: {stats['files']} archivos, {stats['bytes'] // 1024 // 1024} MB, "
        f"{manifest['elapsed_sec']}s"
    )


if __name__ == "__main__":
    main()
