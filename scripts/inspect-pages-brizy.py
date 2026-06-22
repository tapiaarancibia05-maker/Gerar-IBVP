#!/usr/bin/env python3
import json, re
from pathlib import Path
import pymysql

ROOT = Path(__file__).resolve().parents[1]
text = (ROOT / "backups/wp-config-production.php").read_text(encoding="utf-8", errors="replace")
wp = {k: re.search(r"define\s*\(\s*'" + k + r"'\s*,\s*'([^']*)'", text).group(1) for k in ("DB_NAME", "DB_USER", "DB_PASSWORD")}
creds = json.loads((ROOT / "credentials.local.json").read_text())
conn = pymysql.connect(host=creds["ftp_host"], user=wp["DB_USER"], password=wp["DB_PASSWORD"], database=wp["DB_NAME"], charset="utf8mb4")
cur = conn.cursor()
cur.execute("""
SELECT p.ID, p.post_name, p.post_title,
  MAX(CASE WHEN pm.meta_key='brizy_enabled' THEN pm.meta_value END) enabled,
  MAX(CASE WHEN pm.meta_key='_wp_page_template' THEN pm.meta_value END) tpl
FROM ibv_posts p
LEFT JOIN ibv_postmeta pm ON pm.post_id=p.ID AND pm.meta_key IN ('brizy_enabled','_wp_page_template')
WHERE p.post_type='page' AND p.post_status='publish'
GROUP BY p.ID ORDER BY p.ID
""")
print("ID   slug              enabled  template")
for r in cur.fetchall():
    print(f"{r[0]:4} {r[1]:18} {str(r[3]):7}  {r[4]}")
conn.close()
