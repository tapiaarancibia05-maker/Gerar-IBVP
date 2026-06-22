#!/usr/bin/env python3
import json
import ssl
import base64
import urllib.request
from pathlib import Path

c = json.loads(Path("credentials.local.json").read_text())
host = c.get("cpanel_url", "https://cpanel.iglesiabiblicadevalparaiso.org").rstrip("/")
url = host + ":2083/execute/Email/list_pops"
ctx = ssl.create_default_context()
ctx.check_hostname = False
ctx.verify_mode = ssl.CERT_NONE
req = urllib.request.Request(url)
req.add_header(
    "Authorization",
    "Basic " + base64.b64encode(f"{c['ftp_user']}:{c['ftp_password']}".encode()).decode(),
)
body = urllib.request.urlopen(req, context=ctx, timeout=60).read().decode("utf-8", "replace")
print(body[:3000])
