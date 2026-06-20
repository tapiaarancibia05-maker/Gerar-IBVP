#!/usr/bin/env python3
"""Sube release v1.4 a producción por FTP. Por defecto solo simula (--dry-run)."""
from __future__ import annotations

import argparse
import json
import sys
from ftplib import FTP
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
RELEASE = Path(__file__).resolve().parent / "release-v1.4"
CREDS = ROOT / "credentials.local.json"

REMOTE_MU = "wp-content/mu-plugins"
REMOTE_ROOT = "public_html"


def load_creds() -> dict[str, str]:
    if not CREDS.exists():
        raise SystemExit(
            f"Falta {CREDS}. Copia credentials.local.json.example y completa FTP."
        )
    data = json.loads(CREDS.read_text(encoding="utf-8"))
    return {
        "host": data.get("ftp_host", "iglesiabiblicadevalparaiso.org"),
        "user": data["ftp_user"],
        "password": data["ftp_password"],
        "remote_dir": data.get("remote_dir", REMOTE_ROOT),
    }


def collect_files() -> list[tuple[Path, str]]:
    if not RELEASE.is_dir():
        raise SystemExit(
            f"No existe {RELEASE}. Ejecuta: powershell -File deploy/production/package-v1.4.ps1"
        )
    root_scripts = {
        "patch-brizy-ibvp.php",
        "configure-ibvp-contact-forms.php",
        "activate-shortcodes.php",
        "fix-pdf-symlinks.sh",
        "post-deploy-verify.php",
        "run-production-deploy.sh",
        "brizy-regen.php",
    }
    out: list[tuple[Path, str]] = []
    for local in sorted(RELEASE.rglob("*")):
        if not local.is_file():
            continue
        rel = local.relative_to(RELEASE)
        name = rel.name
        if rel.parts[0] == "mu-plugins":
            remote = f"{REMOTE_MU}/{'/'.join(rel.parts[1:])}"
        elif name in root_scripts:
            remote = name
        elif name == "ibvp-smtp-secrets.php.example":
            remote = f"{REMOTE_MU}/ibvp-smtp-secrets.php.example"
        else:
            continue
        out.append((local, remote))
    return out


def ensure_dir(ftp: FTP, path: str) -> None:
    parts = path.strip("/").split("/")[:-1]
    acc = ""
    for p in parts:
        acc += f"/{p}"
        try:
            ftp.cwd(acc)
        except Exception:
            try:
                ftp.mkd(acc)
            except Exception:
                pass


def upload_file(ftp: FTP, local: Path, remote: str, dry_run: bool) -> None:
    print(f"{'[dry-run] ' if dry_run else ''}PUT {local.name} -> {remote}")
    if dry_run:
        return
    ensure_dir(ftp, remote)
    with local.open("rb") as f:
        ftp.storbinary(f"STOR {remote}", f)


def main() -> int:
    parser = argparse.ArgumentParser(description="Upload IBVP v1.4 to production FTP")
    parser.add_argument(
        "--execute",
        action="store_true",
        help="Subir archivos (sin este flag solo lista)",
    )
    args = parser.parse_args()
    dry_run = not args.execute

    files = collect_files()
    print(f"Archivos a subir: {len(files)}")
    if dry_run:
        print("Modo simulación. Usa --execute para subir realmente.\n")

    if dry_run:
        for local, remote in files:
            print(f"  {local.relative_to(RELEASE)} -> {remote}")
        return 0

    creds = load_creds()
    with FTP(creds["host"]) as ftp:
        ftp.login(creds["user"], creds["password"])
        ftp.cwd(creds["remote_dir"])
        for local, remote in files:
            upload_file(ftp, local, remote, dry_run=False)
    print("OK: subida FTP completada. Ejecuta run-production-deploy.sh en cPanel.")
    return 0


if __name__ == "__main__":
    sys.exit(main())
