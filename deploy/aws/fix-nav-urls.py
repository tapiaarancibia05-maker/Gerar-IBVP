#!/usr/bin/env python3
import re
import subprocess

IDS = (7922, 7930)
REPLACEMENTS = [
    (r'(\{"label":"[^"]*Quienes Somos\?","url":)"#"', r'\1"/quienes-somos/"'),
    (r'(\{"label":"[^"]*En Que Creemos\?","url":)"#"', r'\1"/distintivos/"'),
]


def mysql_scalar(sql: str) -> str:
    out = subprocess.check_output(["sudo", "mysql", "gerar_wp", "-N", "-e", sql], text=True)
    return out


def mysql_exec(sql: str) -> None:
    subprocess.run(["sudo", "mysql", "gerar_wp", "-e", sql], check=True)


for pid in IDS:
    content = mysql_scalar(f"SELECT post_content FROM ibv_posts WHERE ID={pid};")
    new = content
    for pattern, repl in REPLACEMENTS:
        new = re.sub(pattern, repl, new)
    if new == content:
        print(f"ID {pid}: sin cambios")
        continue
    escaped = new.replace("\\", "\\\\").replace("'", "\\'")
    mysql_exec(f"UPDATE ibv_posts SET post_content='{escaped}' WHERE ID={pid};")
    print(f"ID {pid}: actualizado")
