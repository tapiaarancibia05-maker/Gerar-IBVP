#!/usr/bin/env python3
"""Exporta meta brizy 4068 desde producción vía FTP + restaura en lab."""
from __future__ import annotations

import base64
import json
import subprocess
import sys
from ftplib import FTP
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
CREDS = ROOT / "credentials.local.json"
COMPUTE = ROOT / "deploy" / "aws" / "created" / "compute-us-east-1.json"
EXPORT_PHP = ROOT / "deploy" / "aws" / "export-brizy-4068-production.php"
RESTORE_PHP = ROOT / "deploy" / "aws" / "restore-qs-brizy.php"
REMOTE = "_ibvp_export_brizy_4068.php"
KEY = "ibvp-export-4068"


def main() -> None:
    creds = json.loads(CREDS.read_text(encoding="utf-8"))
    host = creds["ftp_host"]
    site = f"https://{host}" if not str(host).startswith("http") else host.rstrip("/")

    ftp = FTP(host, timeout=120)
    ftp.login(creds["ftp_user"], creds["ftp_password"])
    ftp.cwd(creds.get("remote_dir", "public_html").strip("/"))
    with open(EXPORT_PHP, "rb") as f:
        ftp.storbinary(f"STOR {REMOTE}", f)
    ftp.quit()
    print(f"uploaded {REMOTE}")

    import urllib.request

    urls = [
        f"https://{host}/{REMOTE}?key={KEY}",
        f"http://{host}/{REMOTE}?key={KEY}",
        f"https://www.{host}/{REMOTE}?key={KEY}",
    ]
    payload = None
    last_err = None
    for url in urls:
        try:
            req = urllib.request.Request(url, headers={"User-Agent": "IBVP-Export/1.0"})
            with urllib.request.urlopen(req, timeout=120) as resp:
                payload = json.loads(resp.read().decode("utf-8"))
            print(f"fetched {url}")
            break
        except Exception as exc:
            last_err = exc
            print(f"fail {url}: {exc}")
    if payload is None:
        sys.exit(f"export failed: {last_err}")

    if "brizy" not in payload:
        sys.exit("export sin meta brizy")

    print("keys:", ", ".join(sorted(payload)))

    brizy_raw = base64.b64decode(payload["brizy"])
    out = ROOT / "deploy" / "aws" / "restore-brizy-4068.ser"
    out.write_bytes(brizy_raw)
    print(f"brizy len={len(brizy_raw)}")

    compute = json.loads(COMPUTE.read_text(encoding="utf-8-sig"))
    pem, ip, user = compute["key_pem"], compute["instance"]["public_ip"], compute["instance"]["ssh_user"]

    manifest = ROOT / "deploy" / "aws" / "brizy-4068-manifest.json"
    manifest.write_text(json.dumps(payload), encoding="utf-8")
    subprocess.run(
        ["scp", "-i", pem, "-o", "StrictHostKeyChecking=no", str(manifest), f"{user}@{ip}:/tmp/brizy-4068-manifest.json"],
        check=True,
    )
    restore_script = ROOT / "deploy" / "aws" / "restore-qs-brizy-full.php"
    subprocess.run(
        ["scp", "-i", pem, "-o", "StrictHostKeyChecking=no", str(restore_script), f"{user}@{ip}:/tmp/restore-qs-brizy-full.php"],
        check=True,
    )
    r = subprocess.run(
        ["ssh", "-i", pem, "-o", "StrictHostKeyChecking=no", f"{user}@{ip}", "sudo php /tmp/restore-qs-brizy-full.php"],
        capture_output=True,
    )
    print(r.stdout.decode("utf-8", errors="replace"))
    if r.returncode != 0:
        print(r.stderr.decode("utf-8", errors="replace")[:500], file=sys.stderr)
        sys.exit(r.returncode)

    # cleanup production
    ftp = FTP(host, timeout=120)
    ftp.login(creds["ftp_user"], creds["ftp_password"])
    ftp.cwd(creds.get("remote_dir", "public_html").strip("/"))
    try:
        ftp.delete(REMOTE)
        print("deleted remote export script")
    except Exception as exc:
        print(f"warn delete: {exc}")
    ftp.quit()

    verify = subprocess.run(
        [
            "ssh",
            "-i",
            pem,
            "-o",
            "StrictHostKeyChecking=no",
            f"{user}@{ip}",
            "python3 /tmp/verify-bio-content.py 2>/dev/null || python3 -c \"import urllib.request; h=urllib.request.urlopen('http://127.0.0.1/quienes-somos/').read().decode(); print('minnesota',h.count('Vivimos en Chile durante un año')); print('rodrigo','Rodrigo Ávila' in h)\"",
        ],
        capture_output=True,
        text=True,
    )
    print(verify.stdout or verify.stderr)


if __name__ == "__main__":
    main()
