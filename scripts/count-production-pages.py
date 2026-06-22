#!/usr/bin/env python3
"""Cuenta paginas WordPress en produccion via MySQL remoto desde EC2 lab."""
from __future__ import annotations

import json
import re
import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
WPCONFIG = ROOT / "backups" / "wp-config-production.php"
COMPUTE = ROOT / "deploy" / "aws" / "created" / "compute-us-east-1.json"
CREDS = ROOT / "credentials.local.json"


def parse_wp() -> dict[str, str]:
    text = WPCONFIG.read_text(encoding="utf-8", errors="replace")
    out: dict[str, str] = {}
    for key in ("DB_NAME", "DB_USER", "DB_PASSWORD"):
        m = re.search(r"define\s*\(\s*'" + key + r"'\s*,\s*'([^']*)'", text)
        if m:
            out[key] = m.group(1)
    m = re.search(r"\$table_prefix\s*=\s*'([^']*)'", text)
    out["prefix"] = m.group(1) if m else "ibv_"
    return out


def main() -> None:
    if not WPCONFIG.exists() or not COMPUTE.exists():
        sys.exit("Faltan wp-config-production.php o compute-us-east-1.json")

    wp = parse_wp()
    compute = json.loads(COMPUTE.read_text(encoding="utf-8-sig"))
    creds = json.loads(CREDS.read_text(encoding="utf-8"))
    pem = compute["key_pem"]
    ip = compute["instance"]["public_ip"]
    ssh_user = compute["instance"]["ssh_user"]
    hosts = [creds.get("ftp_host", "iglesiabiblicadevalparaiso.org"), "162.241.62.4", "localhost"]
    p = wp["prefix"]
    db_pass = wp["DB_PASSWORD"].replace("'", "'\\''")

    sql = f"""
SELECT post_status, COUNT(*) AS n FROM {p}posts
WHERE post_type='page' GROUP BY post_status ORDER BY post_status;
SELECT ID, post_name, post_title, post_status FROM {p}posts
WHERE post_type='page' ORDER BY post_status, ID;
SELECT option_name, option_value FROM {p}options
WHERE option_name IN ('show_on_front','page_on_front','page_for_posts');
"""

    ok_host = None
    for host in dict.fromkeys(hosts):
        test_cmd = (
            f"mysql -h {host} -u {wp['DB_USER']} -p'{db_pass}' "
            f"-N -e 'SELECT 1' {wp['DB_NAME']} 2>/dev/null && echo MYSQL_OK"
        )
        proc = subprocess.run(
            ["ssh", "-i", pem, "-o", "StrictHostKeyChecking=no", f"{ssh_user}@{ip}", test_cmd],
            capture_output=True,
            text=True,
        )
        if "MYSQL_OK" in proc.stdout:
            ok_host = host
            break

    if not ok_host:
        print("FALLBACK: consultando BD local del lab (copia sincronizada)")
        sql_escaped = sql.replace('"', '\\"')
        proc = subprocess.run(
            ["ssh", "-i", pem, "-o", "StrictHostKeyChecking=no", f"{ssh_user}@{ip}",
             f'sudo mysql gerar_wp -e "{sql_escaped}"'],
            capture_output=True,
            text=True,
        )
        print(proc.stdout)
        if proc.stderr:
            print(proc.stderr, file=sys.stderr)
        return

    print(f"MySQL produccion via {ok_host}")
    remote_sql = sql.replace("'", "'\"'\"'")
    cmd = (
        f"mysql -h {ok_host} -u {wp['DB_USER']} -p'{db_pass}' {wp['DB_NAME']} -e \"{sql}\""
    )
    proc = subprocess.run(
        ["ssh", "-i", pem, "-o", "StrictHostKeyChecking=no", f"{ssh_user}@{ip}", cmd],
        capture_output=True,
        text=True,
    )
    print(proc.stdout)
    if proc.returncode != 0:
        print(proc.stderr, file=sys.stderr)
        sys.exit(proc.returncode)


if __name__ == "__main__":
    main()
