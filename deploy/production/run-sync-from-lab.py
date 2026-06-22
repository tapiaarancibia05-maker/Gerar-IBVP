#!/usr/bin/env python3
"""Sincroniza páginas Brizy lab→prod, home options y URLs rotas."""
from __future__ import annotations

import json
import secrets
import subprocess
import urllib.request
from ftplib import FTP
from io import BytesIO
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
PROD = Path(__file__).resolve().parent
CREDS = ROOT / "credentials.local.json"
PEM = ROOT / "deploy" / "aws" / "created" / "gerar-ibvp-lab.pem"
LAB = "ubuntu@98.93.93.128"
EXPORT_PHP = ROOT / "deploy" / "aws" / "export-brizy-page.php"

# Home primero; resto alineado con patch-brizy-ibvp.php
PAGE_IDS = [9, 4068, 5673, 2105, 5711]
PROD_BASE = "https://iglesiabiblicadevalparaiso.org"


def export_page(page_id: int) -> Path:
    subprocess.run(
        [
            "scp",
            "-i",
            str(PEM),
            "-o",
            "StrictHostKeyChecking=no",
            str(EXPORT_PHP),
            f"{LAB}:/tmp/export-brizy-page.php",
        ],
        check=True,
    )
    out = subprocess.check_output(
        [
            "ssh",
            "-i",
            str(PEM),
            "-o",
            "StrictHostKeyChecking=no",
            LAB,
            f"sudo php /tmp/export-brizy-page.php {page_id}",
        ],
        text=True,
        encoding="utf-8",
    )
    path = PROD / f"brizy-{page_id}-lab-export.json"
    path.write_text(out, encoding="utf-8")
    data = json.loads(out)
    print(f"  export {page_id}: keys={len(data.get('meta', {}))}")
    return path


def ftp_upload(creds: dict, remote_name: str, content: bytes) -> None:
    with FTP(creds["ftp_host"]) as ftp:
        ftp.login(creds["ftp_user"], creds["ftp_password"])
        ftp.cwd("/public_html")
        ftp.storbinary(f"STOR {remote_name}", BytesIO(content))


def ftp_upload_file(creds: dict, remote_name: str, local: Path) -> None:
    with FTP(creds["ftp_host"]) as ftp:
        ftp.login(creds["ftp_user"], creds["ftp_password"])
        ftp.cwd("/public_html")
        with local.open("rb") as f:
            ftp.storbinary(f"STOR {remote_name}", f)


def run_web(creds: dict, script: str, token: str, extra: str = "") -> str:
    php = (PROD / script).read_text(encoding="utf-8").replace("__TOKEN__", token)
    remote = script
    ftp_upload(creds, remote, php.encode("utf-8"))
    url = f"{PROD_BASE}/{script.replace('.php', '.php')}?k={token}{extra}"
    req = urllib.request.Request(url, headers={"User-Agent": "Mozilla/5.0 Chrome/120"})
    with urllib.request.urlopen(req, timeout=300) as resp:
        return resp.read().decode("utf-8", errors="replace")


def upload_mu_plugins(creds: dict) -> None:
    mu = ROOT / "deploy" / "wordpress" / "mu-plugins"
    files = [
        "ibvp-guard-brizy-meta.php",
        "ibvp-site-header.php",
        "ibvp-brizy-downloads.php",
        "ibvp-contact-forms.php",
        "ibvp-youtube-sermons.php",
        "ibvp-latest-articles.php",
    ]
    with FTP(creds["ftp_host"]) as ftp:
        ftp.login(creds["ftp_user"], creds["ftp_password"])
        ftp.cwd("/public_html/wp-content/mu-plugins")
        for name in files:
            with (mu / name).open("rb") as f:
                ftp.storbinary(f"STOR {name}", f)
        try:
            ftp.delete("ibvp-guard-distintivos-brizy.php")
        except Exception:
            pass
        header_dir = mu / "ibvp-site-header"
        if header_dir.is_dir():
            try:
                ftp.mkd("ibvp-site-header")
            except Exception:
                pass
            ftp.cwd("ibvp-site-header")
            for item in header_dir.iterdir():
                if item.is_file():
                    with item.open("rb") as f:
                        ftp.storbinary(f"STOR {item.name}", f)
    print("  mu-plugins actualizados")


def verify() -> bool:
    from scripts.compare_prod_lab import main as compare_main  # type: ignore

    return False


def main() -> int:
    creds = json.loads(CREDS.read_text(encoding="utf-8"))
    print("=== Sync lab -> produccion ===\n")
    upload_mu_plugins(creds)

    for page_id in PAGE_IDS:
        print(f"Página {page_id}...")
        local_json = export_page(page_id)
        token = secrets.token_hex(16)
        ftp_upload_file(creds, f"brizy-{page_id}-lab-export.json", local_json)
        body = run_web(
            creds,
            "restore-brizy-page-web.php",
            token,
            extra=f"&page={page_id}",
        )
        print(body[-800:] if len(body) > 800 else body)
        if "done page=" not in body:
            print(f"WARN restore page {page_id}")
            return 1

    token = secrets.token_hex(16)
    print("\nOpciones home...")
    print(run_web(creds, "sync-home-options-web.php", token))

    token = secrets.token_hex(16)
    print("\nFix URLs lab/viejas...")
    print(run_web(creds, "fix-lab-urls-web.php", token))

    print("\n=== Verificación ===")
    report = subprocess.check_output(
        ["python", str(ROOT / "scripts" / "prod-lab-report.py")],
        text=True,
        encoding="utf-8",
    )
    print(report)
    scan = subprocess.check_output(
        ["python", str(ROOT / "scripts" / "scan-home-bad-urls.py")],
        text=True,
        encoding="utf-8",
    )
    print(scan)
    if "/                     200    200  DIFF" in report:
        print("WARN: home u otra página aún difiere")
        return 1
    if "bad_urls=" in scan and "bad_urls=0" not in scan.split("prod:")[1].split("\n")[0]:
        print("WARN: prod aún tiene URLs lab")
    print("\nOK: sync completado")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
