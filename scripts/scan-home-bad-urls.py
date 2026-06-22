#!/usr/bin/env python3
"""Escaneo rápido home prod vs lab y URLs incorrectas."""
import re
import urllib.request

UA = {"User-Agent": "Mozilla/5.0 Chrome/120"}
BAD = ("98.93.93.128", "3.236.144.229")


def scan(label: str, url: str) -> None:
    html = urllib.request.urlopen(
        urllib.request.Request(url, headers=UA), timeout=60
    ).read().decode("utf-8", "replace")
    urls = re.findall(r"https?://[^\s\"'<>]+", html)
    bad = [u for u in urls if any(b in u for b in BAD)]
    print(
        f"{label}: len={len(html)} slider={'brz-slick-slider' in html} "
        f"nivaro={'wp-block-navigation' in html} contact={'CONTACTAR' in html} "
        f"bad_urls={len(bad)}"
    )
    for u in bad[:5]:
        print(f"  {u}")


if __name__ == "__main__":
    scan("prod", "https://iglesiabiblicadevalparaiso.org/")
    scan("lab", "http://98.93.93.128/")
