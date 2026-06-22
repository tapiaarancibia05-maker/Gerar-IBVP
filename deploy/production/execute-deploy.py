#!/usr/bin/env python3
"""Despliegue IBVP v1.4: backup FTP selectivo, subida release, SSH deploy."""
from __future__ import annotations

import json
import sys
import time
from datetime import datetime
from ftplib import FTP, error_perm
from io import BytesIO
from pathlib import Path

try:
    import paramiko
except ImportError:
    raise SystemExit("pip install paramiko")

ROOT = Path(__file__).resolve().parents[2]
RELEASE = Path(__file__).resolve().parent / "release-v1.4"
CREDS = ROOT / "credentials.local.json"
REMOTE_MU = "wp-content/mu-plugins"
REMOTE_ROOT = "public_html"

ROOT_SCRIPTS = {
    "patch-brizy-ibvp.php",
    "configure-ibvp-contact-forms.php",
    "activate-shortcodes.php",
    "fix-pdf-symlinks.sh",
    "post-deploy-verify.php",
    "run-production-deploy.sh",
    "brizy-regen.php",
}


def load_creds() -> dict[str, str]:
    data = json.loads(CREDS.read_text(encoding="utf-8"))
    return {
        "host": data.get("ftp_host", "iglesiabiblicadevalparaiso.org"),
        "user": data["ftp_user"],
        "password": data["ftp_password"],
        "remote_dir": data.get("remote_dir", REMOTE_ROOT),
    }


def collect_upload_files() -> list[tuple[Path, str]]:
    out: list[tuple[Path, str]] = []
    for local in sorted(RELEASE.rglob("*")):
        if not local.is_file():
            continue
        rel = local.relative_to(RELEASE)
        if rel.parts[0] == "mu-plugins":
            remote = f"{REMOTE_MU}/{'/'.join(rel.parts[1:])}"
        elif rel.name in ROOT_SCRIPTS:
            remote = rel.name
        elif rel.name == "ibvp-smtp-secrets.php.example":
            remote = f"{REMOTE_MU}/ibvp-smtp-secrets.php.example"
        else:
            continue
        out.append((local, remote))
    return out


def ftp_go(ftp: FTP, creds: dict[str, str], *parts: str) -> None:
    """Navega desde / hasta remote_dir + parts."""
    ftp.cwd("/")
    ftp.cwd(creds["remote_dir"])
    for part in parts:
        if not part:
            continue
        try:
            ftp.cwd(part)
        except error_perm:
            ftp.mkd(part)
            ftp.cwd(part)


def backup_mu_plugins(ftp: FTP, creds: dict[str, str], dest: Path) -> None:
    dest.mkdir(parents=True, exist_ok=True)
    saved = 0
    try:
        ftp_go(ftp, creds, "wp-content", "mu-plugins")
    except error_perm:
        print("  (sin mu-plugins previos en servidor)")
        return
    buf = BytesIO()

    def grab(name: str) -> None:
        nonlocal saved
        if name in (".", ".."):
            return
        try:
            ftp.retrbinary(f"RETR {name}", buf.write)
            (dest / name.replace("/", "_")).write_bytes(buf.getvalue())
            buf.seek(0)
            buf.truncate(0)
            saved += 1
            print(f"  backup: {name}")
        except error_perm:
            pass

    for name, facts in ftp.mlsd():
        if facts.get("type") == "dir" and name == "ibvp-site-header":
            ftp.cwd("ibvp-site-header")
            sub = dest / "ibvp-site-header"
            sub.mkdir(exist_ok=True)
            for sname, sfacts in ftp.mlsd():
                if sfacts.get("type") == "file":
                    ftp.retrbinary(f"RETR {sname}", (sub / sname).open("wb").write)
                    saved += 1
                    print(f"  backup: ibvp-site-header/{sname}")
            ftp.cwd("..")
        elif facts.get("type") == "file" and name.startswith("ibvp-"):
            grab(name)
    print(f"  archivos respaldados: {saved}")


def upload_release(ftp: FTP, creds: dict[str, str], files: list[tuple[Path, str]]) -> None:
    for local, remote in files:
        parts = remote.split("/")
        if len(parts) == 1:
            ftp_go(ftp, creds)
        else:
            ftp_go(ftp, creds, *parts[:-1])
        with local.open("rb") as f:
            ftp.storbinary(f"STOR {parts[-1]}", f)
        print(f"  PUT {remote}")


def ssh_deploy(creds: dict[str, str]) -> str:
    client = paramiko.SSHClient()
    client.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    hosts = [creds["host"], "162.241.62.4"]
    last_err = None
    for host in dict.fromkeys(hosts):
        try:
            print(f"  SSH connect {host} ...")
            client.connect(
                host,
                username=creds["user"],
                password=creds["password"],
                timeout=30,
                allow_agent=False,
                look_for_keys=False,
            )
            break
        except Exception as exc:
            last_err = exc
            print(f"  FAIL {host}: {exc}")
    else:
        raise RuntimeError(f"No SSH: {last_err}")

    wp_root = f"/home/{creds['user']}/{creds['remote_dir']}"
    cmd = f"cd {wp_root} && sed -i 's/\\r$//' run-production-deploy.sh fix-pdf-symlinks.sh 2>/dev/null; bash run-production-deploy.sh"
    print(f"  RUN: bash run-production-deploy.sh in {wp_root}")
    stdin, stdout, stderr = client.exec_command(cmd, get_pty=True, timeout=600)
    out = stdout.read().decode("utf-8", errors="replace")
    err = stderr.read().decode("utf-8", errors="replace")
    code = stdout.channel.recv_exit_status()
    client.close()
    combined = out + err
    print(combined)
    if code != 0:
        raise RuntimeError(f"Deploy script exit {code}")
    return combined


def verify_urls() -> None:
    import urllib.request

    base = "https://iglesiabiblicadevalparaiso.org"
    paths = ["/", "/quienes-somos/", "/distintivos/", "/articulos/", "/sermones/"]
    print("\n=== Verificación HTTP ===")
    for path in paths:
        url = base + path
        try:
            req = urllib.request.Request(url, headers={"User-Agent": "IBVP-Deploy/1.4"})
            with urllib.request.urlopen(req, timeout=45) as resp:
                code = resp.getcode()
                body = resp.read(8000).decode("utf-8", errors="replace")
            flags = []
            if "ibvp-header" in body:
                flags.append("header")
            if "{{brizy_dc_" in body and "quienes" in path:
                flags.append("RAW_TAGS")
            if "data-ibvp-distintivos-list" in body:
                flags.append("dist-list")
            print(f"  {code} {path} {' '.join(flags)}")
        except Exception as exc:
            print(f"  FAIL {path}: {exc}")


def main() -> int:
    if not CREDS.exists():
        raise SystemExit(f"Falta {CREDS}")
    if not RELEASE.is_dir():
        raise SystemExit("Ejecuta package-v1.4.ps1 primero")

    creds = load_creds()
    stamp = datetime.now().strftime("%Y-%m-%d-%H%M")
    backup_dir = ROOT / "backups" / f"pre-v1.4-mu-plugins-{stamp}"
    files = collect_upload_files()
    print(f"=== IBVP deploy v1.4 ===")
    print(f"Archivos a subir: {len(files)}")
    print(f"Backup: {backup_dir}\n")

    with FTP(creds["host"]) as ftp:
        ftp.login(creds["user"], creds["password"])
        print("1) Backup mu-plugins ...")
        backup_mu_plugins(ftp, creds, backup_dir)
        print("\n2) Subida FTP ...")
        upload_release(ftp, creds, files)
    print("\n3) Deploy SSH ...")
    ssh_deploy(creds)
    verify_urls()
    print("\nOK: despliegue completado.")
    return 0


if __name__ == "__main__":
    sys.exit(main())
