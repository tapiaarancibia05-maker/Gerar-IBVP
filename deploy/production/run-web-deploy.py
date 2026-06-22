#!/usr/bin/env python3
"""Ejecuta deploy web en HostGator (sin SSH)."""
from __future__ import annotations

import json
import secrets
import urllib.request
from ftplib import FTP
from io import BytesIO
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
PROD = Path(__file__).resolve().parent
CREDS = ROOT / "credentials.local.json"

WEB_FILES = [
    "ibvp-web-orchestrator.php",
    "patch-brizy-ibvp-web.php",
    "patch-brizy-ibvp.php",
    "configure-ibvp-contact-forms.php",
    "activate-shortcodes.php",
    "fix-pdf-symlinks.php",
    "post-deploy-verify-web.php",
]


def load_creds() -> dict[str, str]:
    data = json.loads(CREDS.read_text(encoding="utf-8"))
    return {
        "host": data.get("ftp_host", "iglesiabiblicadevalparaiso.org"),
        "user": data["ftp_user"],
        "password": data["ftp_password"],
        "remote_dir": data.get("remote_dir", "public_html"),
    }


def ftp_go(ftp: FTP, creds: dict[str, str]) -> None:
    ftp.cwd("/")
    ftp.cwd(creds["remote_dir"])


def upload_registry_patch(ftp: FTP, creds: dict[str, str]) -> None:
    remote = "wp-content/plugins/brizy/vendor/bagrinsergiu/content-placeholder/lib/Registry.php"
    local = PROD / "Registry.php.patched"
    ftp.cwd("/")
    ftp.cwd(creds["remote_dir"])
    parts = remote.split("/")
    for part in parts[:-1]:
        ftp.cwd(part)
    with local.open("rb") as f:
        ftp.storbinary(f"STOR {parts[-1]}", f)
    print(f"  PUT {remote} (patched)")


def main() -> int:
    token = secrets.token_hex(16)
    creds = load_creds()
    orchestrator = (PROD / "ibvp-web-orchestrator.php").read_text(encoding="utf-8")
    orchestrator = orchestrator.replace("__TOKEN__", token)

    print(f"Token deploy: {token[:8]}...")

    with FTP(creds["host"]) as ftp:
        ftp.login(creds["user"], creds["password"])
        print("0) Registry.php parcheado ...")
        upload_registry_patch(ftp, creds)
        ftp_go(ftp, creds)
        for name in WEB_FILES:
            local = PROD / name
            if name == "ibvp-web-orchestrator.php":
                ftp.storbinary(
                    "STOR ibvp-web-orchestrator.php",
                    BytesIO(orchestrator.encode("utf-8")),
                )
            else:
                with local.open("rb") as f:
                    ftp.storbinary(f"STOR {name}", f)
            print(f"  PUT {name}")

    url = f"https://iglesiabiblicadevalparaiso.org/ibvp-web-orchestrator.php?k={token}"
    print(f"\nGET {url[:60]}...")
    req = urllib.request.Request(url, headers={"User-Agent": "IBVP-WebDeploy/1.4"})
    with urllib.request.urlopen(req, timeout=600) as resp:
        body = resp.read().decode("utf-8", errors="replace")
    print(body[-4000:] if len(body) > 4000 else body)

    if "OK: deploy web completado" not in body:
        print("\nWARN: revisar salida del deploy web")
        return 1

    paths = ["/", "/quienes-somos/", "/distintivos/", "/articulos/", "/sermones/"]
    print("\n=== Verificación ===")
    for path in paths:
        u = "https://iglesiabiblicadevalparaiso.org" + path
        try:
            with urllib.request.urlopen(
                urllib.request.Request(u, headers={"User-Agent": "IBVP-Verify/1.4"}),
                timeout=45,
            ) as r:
                print(f"  {r.getcode()} {path}")
        except Exception as exc:
            print(f"  FAIL {path}: {exc}")

    print("\nOK: deploy web ejecutado.")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
