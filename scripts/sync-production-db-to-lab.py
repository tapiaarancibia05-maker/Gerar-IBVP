#!/usr/bin/env python3
"""Exporta BD produccion via MySQL remoto (cPanel add_host + mysqldump en EC2)."""
from __future__ import annotations

import base64
import json
import re
import ssl
import subprocess
import sys
import urllib.parse
import urllib.request
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
CREDS = ROOT / "credentials.local.json"
WPCONFIG = ROOT / "backups" / "wp-config-production.php"
COMPUTE = ROOT / "deploy" / "aws" / "created" / "compute-us-east-1.json"
OUT_SQL = ROOT / "backups" / "production-dump.sql.gz"


def cpanel_request(host: str, user: str, password: str, module: str, func: str, params: dict | None = None) -> dict:
    base = host.rstrip("/")
    if not base.startswith("http"):
        base = f"https://{base}"
    q = urllib.parse.urlencode(params or {})
    path = f"/execute/{module}/{func}"
    url = f"{base}:2083{path}" + (f"?{q}" if q else "")
    ctx = ssl.create_default_context()
    ctx.check_hostname = False
    ctx.verify_mode = ssl.CERT_NONE
    req = urllib.request.Request(url)
    req.add_header("Authorization", "Basic " + base64.b64encode(f"{user}:{password}".encode()).decode())
    with urllib.request.urlopen(req, context=ctx, timeout=180) as resp:
        return json.loads(resp.read().decode("utf-8", errors="replace"))


def parse_wp() -> dict[str, str]:
    text = WPCONFIG.read_text(encoding="utf-8", errors="replace")
    out: dict[str, str] = {}
    for key in ("DB_NAME", "DB_USER", "DB_PASSWORD", "DB_HOST"):
        m = re.search(r"define\s*\(\s*'" + key + r"'\s*,\s*'([^']*)'", text)
        if m:
            out[key] = m.group(1)
    m = re.search(r"\$table_prefix\s*=\s*'([^']*)'", text)
    if m:
        out["table_prefix"] = m.group(1)
    return out


def ssh_run(compute: dict, cmd: str) -> None:
    pem = compute["key_pem"]
    ip = compute["instance"]["public_ip"]
    user = compute["instance"]["ssh_user"]
    full = ["ssh", "-i", pem, "-o", "StrictHostKeyChecking=no", f"{user}@{ip}", cmd]
    print("+ ssh ...", cmd[:80])
    subprocess.run(full, check=True)


def main() -> None:
    if not WPCONFIG.exists():
        raise SystemExit("Falta backups/wp-config-production.php")
    if not COMPUTE.exists():
        raise SystemExit("Falta compute-us-east-1.json")

    creds = json.loads(CREDS.read_text(encoding="utf-8"))
    cpanel = creds.get("cpanel_url", f"https://{creds['ftp_host']}").replace("/login/", "").rstrip("/")
    user = creds["ftp_user"]
    password = creds["ftp_password"]
    wp = parse_wp()
    compute = json.loads(COMPUTE.read_text(encoding="utf-8-sig"))
    lab_ip = compute["instance"]["public_ip"]
    lab_url = compute["site_url"]
    prefix = wp.get("table_prefix", "ibv_")

    print(f"1) Autorizar MySQL remoto desde EC2 {lab_ip} ...")
    r = cpanel_request(cpanel, user, password, "Mysql", "add_host", {"host": lab_ip})
    print(json.dumps(r, indent=2)[:400])

    hosts_to_try = [
        creds["ftp_host"],
        "162.241.62.4",
        "localhost",
    ]
    si = cpanel_request(cpanel, user, password, "Variables", "get_user_information")
    if si.get("data"):
        for k in ("host", "hostname", "servername"):
            v = si["data"].get(k)
            if v:
                hosts_to_try.insert(0, v)

    db_name = wp["DB_NAME"]
    db_user = wp["DB_USER"]
    db_pass = wp["DB_PASSWORD"]
    remote_dump = "/tmp/prod-dump.sql.gz"

    ok_host = None
    for host in dict.fromkeys(hosts_to_try):
        print(f"2) Probar mysqldump via {host} ...")
        test = (
            f"mysql -h {host} -u {db_user} -p'{db_pass}' -e 'SELECT 1' {db_name} "
            f"2>/dev/null && echo MYSQL_OK"
        )
        pem = compute["key_pem"]
        ip = lab_ip
        ssh_user = compute["instance"]["ssh_user"]
        proc = subprocess.run(
            ["ssh", "-i", pem, "-o", "StrictHostKeyChecking=no", f"{ssh_user}@{ip}", test],
            capture_output=True,
            text=True,
        )
        if "MYSQL_OK" in proc.stdout:
            ok_host = host
            print(f"   Conexion OK: {host}")
            break
        print(f"   fallo: {(proc.stderr or proc.stdout)[:120]}")

    if not ok_host:
        raise SystemExit(
            "No se pudo conectar a MySQL remoto. En cPanel > MySQL remoto, agregue la IP "
            f"{lab_ip} manualmente y reintente."
        )

    dump_cmd = (
        f"set -e; mysqldump -h {ok_host} -u {db_user} -p'{db_pass}' "
        f"--single-transaction --quick {db_name} | gzip -c > {remote_dump}; "
        f"ls -lh {remote_dump}"
    )
    ssh_run(compute, dump_cmd)

    print("3) Importar en MariaDB local del lab ...")
    prod_urls = [
        "https://iglesiabiblicadevalparaiso.org",
        "http://iglesiabiblicadevalparaiso.org",
        "https://www.iglesiabiblicadevalparaiso.org",
        "http://www.iglesiabiblicadevalparaiso.org",
    ]
    import_cmd = (
        "set -e; "
        "sudo mysql -e 'DROP DATABASE IF EXISTS gerar_wp; CREATE DATABASE gerar_wp "
        "CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;'; "
        f"gunzip -c {remote_dump} | sudo mysql gerar_wp; "
    )
    for old in prod_urls:
        old_esc = old.replace("'", "'\\''")
        lab_esc = lab_url.replace("'", "'\\''")
        import_cmd += (
            f"sudo mysql gerar_wp -e \"UPDATE {prefix}options "
            f"SET option_value='{lab_esc}' WHERE option_name IN ('siteurl','home');\"; "
        )
        import_cmd += (
            f"sudo mysql gerar_wp -e \"UPDATE {prefix}posts "
            f"SET post_content=REPLACE(post_content,'{old_esc}','{lab_esc}');\"; "
        )
    import_cmd += "echo DONE"
    ssh_run(compute, import_cmd)

    print(f"\nOK. Sitio lab: {lab_url}")
    print("Pruebe /quienes-somos/ y otras paginas internas.")


if __name__ == "__main__":
    main()
