#!/usr/bin/env python3
"""Busca wp-12c7b709 en uploads producción (FTP)."""
import json
from ftplib import FTP
from pathlib import Path

c = json.loads(Path("credentials.local.json").read_text())
needle = "12c7b709"
with FTP(c["ftp_host"]) as ftp:
    ftp.login(c["ftp_user"], c["ftp_password"])
    ftp.cwd("/public_html/wp-content/uploads")
    for year in ftp.nlst():
        if not year.isdigit():
            continue
        try:
            ftp.cwd(f"/public_html/wp-content/uploads/{year}")
        except Exception:
            continue
        for month in ftp.nlst():
            if month in (".", "..") or not month.isdigit():
                continue
            path = f"/public_html/wp-content/uploads/{year}/{month}"
            try:
                ftp.cwd(path)
            except Exception:
                continue
            for name in ftp.nlst():
                if needle in name:
                    print(f"FOUND /wp-content/uploads/{year}/{month}/{name}")
