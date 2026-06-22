#!/usr/bin/env python3
"""Consulta paginas WordPress en MySQL produccion (HostGator)."""
from __future__ import annotations

import json
import re
import sys
from pathlib import Path

try:
    import pymysql
except ImportError:
    sys.exit("pip install pymysql")

ROOT = Path(__file__).resolve().parents[1]
WPCONFIG = ROOT / "backups" / "wp-config-production.php"
CREDS = ROOT / "credentials.local.json"


def parse_wp() -> dict[str, str]:
    text = WPCONFIG.read_text(encoding="utf-8", errors="replace")
    out: dict[str, str] = {}
    for key in ("DB_NAME", "DB_USER", "DB_PASSWORD"):
        m = re.search(r"define\s*\(\s*'" + key + r"'\s*,\s*'([^']*)'", text)
        if m:
            out[key] = m.group(1)
    return out


def main() -> None:
    wp = parse_wp()
    creds = json.loads(CREDS.read_text(encoding="utf-8"))
    hosts = [creds.get("ftp_host"), "162.241.62.4", "localhost"]
    conn = None
    used = None
    for h in dict.fromkeys(hosts):
        if not h:
            continue
        try:
            conn = pymysql.connect(
                host=h,
                user=wp["DB_USER"],
                password=wp["DB_PASSWORD"],
                database=wp["DB_NAME"],
                connect_timeout=20,
                charset="utf8mb4",
            )
            used = h
            break
        except Exception as e:
            print(f"FAIL {h}: {e}", file=sys.stderr)
    if not conn:
        sys.exit(1)
    print(f"Conectado a MySQL produccion ({used})\n")
    cur = conn.cursor()
    cur.execute(
        "SELECT post_status, COUNT(*) FROM ibv_posts "
        "WHERE post_type='page' GROUP BY post_status ORDER BY post_status"
    )
    print("=== CANTIDAD POR ESTADO ===")
    total = 0
    for status, n in cur.fetchall():
        print(f"  {status}: {n}")
        total += n
    print(f"  TOTAL: {total}\n")
    cur.execute(
        "SELECT ID, post_name, post_title, post_status FROM ibv_posts "
        "WHERE post_type='page' ORDER BY ID"
    )
    rows = cur.fetchall()
    cur.execute(
        "SELECT option_name, option_value FROM ibv_options "
        "WHERE option_name IN ('show_on_front','page_on_front','page_for_posts')"
    )
    front = dict(cur.fetchall())
    print("=== INICIO (INDEX) ===")
    print(f"  show_on_front: {front.get('show_on_front')}")
    print(f"  page_on_front: {front.get('page_on_front')} (ID pagina Home)")
    print(f"  page_for_posts: {front.get('page_for_posts', '') or '(ninguna)'}\n")
    print("=== TODAS LAS PAGINAS ===")
    for pid, slug, title, status in rows:
        mark = "  <- INDEX" if str(pid) == front.get("page_on_front") else ""
        print(f"  {pid:5}  [{status:8}]  /{slug}/  {title}{mark}")
    conn.close()


if __name__ == "__main__":
    main()
