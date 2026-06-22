#!/usr/bin/env python3
"""Audita enlaces e imágenes en prod vs lab (HTTP)."""
from __future__ import annotations

import re
import urllib.error
import urllib.parse
import urllib.request
from collections import defaultdict

LAB = "http://98.93.93.128"
PROD = "https://iglesiabiblicadevalparaiso.org"
PATHS = ["/", "/quienes-somos/", "/distintivos/", "/articulos/", "/sermones/"]
UA = "Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0.0.0"
BAD_HOSTS = ("98.93.93.128", "3.236.144.229", "localhost", "127.0.0.1")


def fetch(base: str, path: str) -> str:
    req = urllib.request.Request(base + path, headers={"User-Agent": UA})
    with urllib.request.urlopen(req, timeout=60) as r:
        return r.read().decode("utf-8", errors="replace")


def extract_urls(html: str) -> set[str]:
    urls: set[str] = set()
    for m in re.finditer(r"""(?:href|src|data-href|data-src|poster)\s*=\s*["']([^"']+)["']""", html, re.I):
        urls.add(m.group(1).strip())
    for m in re.finditer(r"url\(\s*['\"]?([^)'\"]+)", html, re.I):
        urls.add(m.group(1).strip())
    return urls


def normalize(url: str, base: str) -> str | None:
    if not url or url.startswith("#") or url.startswith("mailto:") or url.startswith("tel:"):
        return None
    if url.startswith("javascript:"):
        return None
    return urllib.parse.urljoin(base, url)


def check_url(url: str) -> tuple[int | None, str]:
    req = urllib.request.Request(url, headers={"User-Agent": UA, "Range": "bytes=0-0"})
    try:
        with urllib.request.urlopen(req, timeout=20) as r:
            return r.getcode(), ""
    except urllib.error.HTTPError as e:
        return e.code, str(e.reason)
    except Exception as e:
        return None, str(e)


def audit_site(label: str, base: str) -> dict:
    bad_hosts: list[tuple[str, str]] = []
    asset_fails: list[tuple[str, int | None, str, str]] = []
    checked: set[str] = set()

    for path in PATHS:
        html = fetch(base, path)
        for raw in extract_urls(html):
            url = normalize(raw, base + path)
            if not url:
                continue
            parsed = urllib.parse.urlparse(url)
            host = parsed.netloc.lower()
            if any(b in host for b in BAD_HOSTS):
                bad_hosts.append((path, url))
            if parsed.scheme not in ("http", "https"):
                continue
            if not parsed.path.lower().endswith(
                (".jpg", ".jpeg", ".png", ".gif", ".webp", ".svg", ".pdf", ".css", ".js")
            ):
                continue
            if url in checked:
                continue
            checked.add(url)
            code, err = check_url(url)
            if code is None or code >= 400:
                asset_fails.append((path, code, err, url))

    return {"bad_hosts": bad_hosts, "asset_fails": asset_fails}


def main() -> int:
    print("=== Auditoría assets prod vs lab ===\n")
    for label, base in [("PROD", PROD), ("LAB", LAB)]:
        print(f"--- {label} {base} ---")
        r = audit_site(label, base)
        print(f"  URLs a hosts lab/viejos: {len(r['bad_hosts'])}")
        for path, url in r["bad_hosts"][:15]:
            print(f"    {path} -> {url}")
        if len(r["bad_hosts"]) > 15:
            print(f"    ... +{len(r['bad_hosts']) - 15} más")
        print(f"  Assets rotos (muestra): {len(r['asset_fails'])}")
        for path, code, err, url in r["asset_fails"][:20]:
            print(f"    [{code}] {path} {url[:100]} {err}")
        print()

    prod = audit_site("PROD", PROD)
    fails = len(prod["bad_hosts"]) + len(prod["asset_fails"])
    return 1 if fails else 0


if __name__ == "__main__":
    raise SystemExit(main())
