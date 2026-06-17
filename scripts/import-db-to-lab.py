#!/usr/bin/env python3
"""Importa dump SQL de produccion al MariaDB del lab AWS y ajusta URLs."""
from __future__ import annotations

import argparse
import json
import re
import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
DEFAULT_COMPUTE = ROOT / "deploy" / "aws" / "created" / "compute-us-east-1.json"
DEFAULT_WPCONFIG = ROOT / "backups" / "wp-config-production.php"


def parse_wp_config(path: Path) -> dict[str, str]:
    text = path.read_text(encoding="utf-8", errors="replace")
    out: dict[str, str] = {}
    for key in ("DB_NAME", "DB_USER", "DB_HOST"):
        m = re.search(r"define\s*\(\s*'" + key + r"'\s*,\s*'([^']*)'", text)
        if m:
            out[key] = m.group(1)
    m = re.search(r"\$table_prefix\s*=\s*'([^']*)'", text)
    if m:
        out["table_prefix"] = m.group(1)
    return out


def ssh_base(compute: dict) -> list[str]:
    pem = compute["key_pem"]
    ip = compute["instance"]["public_ip"]
    user = compute["instance"]["ssh_user"]
    return [
        "ssh",
        "-i",
        pem,
        "-o",
        "StrictHostKeyChecking=no",
        "-o",
        "ConnectTimeout=30",
        f"{user}@{ip}",
    ]


def run(cmd: list[str], **kwargs) -> subprocess.CompletedProcess:
    print("+", " ".join(cmd[:6]), "...")
    return subprocess.run(cmd, check=True, **kwargs)


def main() -> None:
    parser = argparse.ArgumentParser(description="Importar SQL al lab Gerar IBVP")
    parser.add_argument("sql_file", help="Ruta al .sql o .sql.gz")
    parser.add_argument("--compute", default=str(DEFAULT_COMPUTE))
    parser.add_argument("--prod-url", default="https://iglesiabiblicadevalparaiso.org")
    parser.add_argument("--lab-url", default="")
    args = parser.parse_args()

    sql_path = Path(args.sql_file)
    if not sql_path.exists():
        raise SystemExit(f"No existe: {sql_path}")

    compute = json.loads(Path(args.compute).read_text(encoding="utf-8"))
    lab_url = args.lab_url or compute["site_url"]
    prod_urls = [
        args.prod_url.rstrip("/"),
        args.prod_url.replace("https://", "http://").rstrip("/"),
        "https://www.iglesiabiblicadevalparaiso.org",
        "http://www.iglesiabiblicadevalparaiso.org",
    ]

    ssh = ssh_base(compute)
    remote_sql = f"/tmp/{sql_path.name}"

    print(f"Subiendo {sql_path.name} al lab {compute['instance']['public_ip']} ...")
    scp = [
        "scp",
        "-i",
        compute["key_pem"],
        "-o",
        "StrictHostKeyChecking=no",
        str(sql_path),
        f"{compute['instance']['ssh_user']}@{compute['instance']['public_ip']}:{remote_sql}",
    ]
    run(scp)

    prefix = "ibv_"
    if DEFAULT_WPCONFIG.exists():
        cfg = parse_wp_config(DEFAULT_WPCONFIG)
        prefix = cfg.get("table_prefix", prefix)

    import_cmd = (
        f"set -e; "
        f"sudo mysql -e 'DROP DATABASE IF EXISTS gerar_wp; CREATE DATABASE gerar_wp "
        f"CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;'; "
    )
    if sql_path.suffix == ".gz" or sql_path.name.endswith(".sql.gz"):
        import_cmd += f"gunzip -c {remote_sql} | sudo mysql gerar_wp; "
    else:
        import_cmd += f"sudo mysql gerar_wp < {remote_sql}; "

    for old in prod_urls:
        old_esc = old.replace("'", "'\\''")
        lab_esc = lab_url.replace("'", "'\\''")
        import_cmd += (
            f"sudo mysql gerar_wp -e \"UPDATE {prefix}options "
            f"SET option_value='{lab_esc}' WHERE option_name IN ('siteurl','home');\" 2>/dev/null || true; "
        )
        import_cmd += (
            f"sudo mysql gerar_wp -e \"UPDATE {prefix}posts SET post_content="
            f"REPLACE(post_content,'{old_esc}','{lab_esc}');\" 2>/dev/null || true; "
        )
        import_cmd += (
            f"sudo mysql gerar_wp -e \"UPDATE {prefix}postmeta SET meta_value="
            f"REPLACE(meta_value,'{old_esc}','{lab_esc}') WHERE meta_value LIKE '%{old_esc}%';\" "
            f"2>/dev/null || true; "
        )

    import_cmd += "echo IMPORT_OK"
    run(ssh + [import_cmd])
    print(f"Listo. Abra {lab_url}")


if __name__ == "__main__":
    main()
