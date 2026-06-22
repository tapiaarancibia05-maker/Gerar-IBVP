#!/usr/bin/env python3
"""Inspección producción vía FTP: plugins correo, mu-plugins, wp-config."""
from __future__ import annotations

import json
import re
from ftplib import FTP
from io import BytesIO
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
CREDS = ROOT / "credentials.local.json"
WPCONFIG = ROOT / "backups" / "wp-config-production.php"


def main() -> None:
    data = json.loads(CREDS.read_text(encoding="utf-8"))
    base = data.get("remote_dir", "public_html")

    ftp = FTP(data["ftp_host"], timeout=60)
    ftp.login(data["ftp_user"], data["ftp_password"])

    print("=== wp-config (correo/SMTP) ===")
    if WPCONFIG.exists():
        text = WPCONFIG.read_text(encoding="utf-8", errors="replace")
        for key in ("DB_NAME", "DB_USER", "DB_HOST"):
            m = re.search(r"define\s*\(\s*'" + key + r"'\s*,\s*'([^']*)'", text)
            print(f"  {key}={m.group(1) if m else '?'}")
        hits = [line.strip() for line in text.splitlines() if re.search(r"smtp|SMTP|mail|MAIL", line, re.I)]
        print("  lineas mail/smtp:", len(hits))
        for line in hits[:8]:
            print(f"    {line[:120]}")
    else:
        print("  (no local wp-config)")

    print("\n=== plugins instalados (mail/smtp) ===")
    ftp.cwd(f"{base}/wp-content/plugins")
    plugins = sorted(n for n, f in ftp.mlsd() if f.get("type") == "dir" and not n.startswith("."))
    mail_plugins = [p for p in plugins if any(x in p.lower() for x in ("mail", "smtp", "postman", "fluent"))]
    print("  total plugins:", len(plugins))
    print("  mail-related:", ", ".join(mail_plugins) if mail_plugins else "(ninguno)")

    print("\n=== mu-plugins producción ===")
    try:
        ftp.cwd(f"{base}/wp-content/mu-plugins")
        mu = sorted(n for n, f in ftp.mlsd() if f.get("type") == "file" and n.endswith(".php"))
        print("  " + ", ".join(mu) if mu else "  (vacío)")
    except Exception as exc:
        print(f"  error: {exc}")

    print("\n=== active_plugins desde BD (archivo export si existe) ===")
    # Buscar dump SQL pequeño en public_html
    ftp.cwd(base)
    sql_files = [n for n, f in ftp.mlsd() if f.get("type") == "file" and n.lower().endswith(".sql")]
    print("  sql en raiz:", ", ".join(sql_files[:5]) if sql_files else "(ninguno)")

    ftp.quit()

    print("\n=== Sitio live /distintivos/ ===")
    import urllib.request

    url = "https://iglesiabiblicadevalparaiso.org/distintivos/"
    req = urllib.request.Request(url, headers={"User-Agent": "IBVP-audit/1.0"})
    with urllib.request.urlopen(req, timeout=25) as resp:
        html = resp.read().decode("utf-8", errors="replace")
    print("  status:", resp.status)
    print("  form bMqnwaRe8URe:", "yes" if "bMqnwaRe8URe" in html else "no")
    print("  pattern tel:", "yes" if 'data-brz-type="Tel"' in html and "pattern=" in html else "no")
    print("  brizy_submit_form:", "yes" if "brizy_submit_form" in html else "no")
    if "iglesiabiblicavalpo@gmail.com" in html:
        print("  email footer visible: yes")

    print("\n=== Conclusión infra ===")
    print("  Producción: hosting compartido HostGator/cPanel (no EC2)")
    print("  AWS EC2 lab: puerto 25 bloqueado → requiere SMTP 587")
    print("  Producción compartida: usa sendmail/exim del host; puerto 25 NO aplica igual que EC2")


if __name__ == "__main__":
    main()
