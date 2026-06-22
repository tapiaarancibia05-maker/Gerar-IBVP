#!/usr/bin/env python3
"""Inspect home page: Nivaro blocks vs Brizy."""
import json
import re
import sys
from pathlib import Path

try:
    import pymysql
    import urllib.request
except ImportError:
    sys.exit("pip install pymysql")

ROOT = Path(__file__).resolve().parents[1]
text = (ROOT / "backups/wp-config-production.php").read_text(encoding="utf-8", errors="replace")
wp = {}
for k in ("DB_NAME", "DB_USER", "DB_PASSWORD"):
    wp[k] = re.search(r"define\s*\(\s*'" + k + r"'\s*,\s*'([^']*)'", text).group(1)
creds = json.loads((ROOT / "credentials.local.json").read_text())

conn = pymysql.connect(
    host=creds.get("ftp_host"),
    user=wp["DB_USER"],
    password=wp["DB_PASSWORD"],
    database=wp["DB_NAME"],
    charset="utf8mb4",
)
cur = conn.cursor()
cur.execute("SELECT option_value FROM ibv_options WHERE option_name='stylesheet'")
theme = cur.fetchone()[0]
cur.execute("SELECT ID, post_title, post_content FROM ibv_posts WHERE ID=9")
row = cur.fetchone()
cur.execute("SELECT meta_key, LEFT(meta_value,80) FROM ibv_postmeta WHERE post_id=9 AND meta_key LIKE 'brizy%'")
brizy_meta = cur.fetchall()
cur.execute("SELECT meta_key, LEFT(meta_value,80) FROM ibv_postmeta WHERE post_id=4068 AND meta_key='brizy-enabled'")
qs_brizy = cur.fetchone()
conn.close()

content = row[2] or ""
has_blocks = "wp:block" in content or "wp:pattern" in content
has_brizy_html = "brz-" in content or "brizy" in content.lower()

print("THEME_ACTIVO:", theme)
print("HOME_ID:", row[0], row[1])
print("CONTENT_LEN:", len(content))
print("HAS_GUTENBERG_BLOCKS:", has_blocks)
print("HAS_BRZ_IN_CONTENT:", has_brizy_html)
print("BRIZY_META_HOME:")
for k, v in brizy_meta:
    print(f"  {k}: {v}")
print("QUIENES_SOMOS brizy-enabled:", qs_brizy)

lab = "http://98.93.93.128"
html = urllib.request.urlopen(f"{lab}/", timeout=30).read().decode("utf-8", errors="replace")
print("\nLAB_HOME_HTML:")
print("  nivaro mentions:", html.lower().count("nivaro"))
print("  brz- classes:", html.count("brz-"))
print("  wp-block-navigation:", "wp-block-navigation" in html)
print("  wp-block-cover:", "wp-block-cover" in html)
print("  brizy_dc tags:", html.count("brizy_dc_"))
