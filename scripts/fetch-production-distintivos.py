#!/usr/bin/env python3
import urllib.request

url = "https://iglesiabiblicadevalparaiso.org/distintivos/"
req = urllib.request.Request(url, headers={"User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64)"})
try:
    with urllib.request.urlopen(req, timeout=30) as r:
        h = r.read().decode("utf-8", "replace")
    print("status", r.status)
    print("form_bMqnwaRe8URe", "bMqnwaRe8URe" in h)
    print("brizy_submit_form", "brizy_submit_form" in h)
    print("pattern_on_tel", "data-brz-type=\"Tel\"" in h and "pattern=" in h)
    print("contactenos", "Contáctenos" in h or "Contactenos" in h)
    if "Fatal error" in h or "error estableciendo" in h.lower():
        print("site_error", "yes")
except Exception as exc:
    print("error", exc)
