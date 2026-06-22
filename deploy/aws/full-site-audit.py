#!/usr/bin/env python3
"""Auditoría completa del lab IBVP: páginas, enlaces y errores de contenido."""
from __future__ import annotations

import json
import re
import subprocess
import sys
import urllib.error
import urllib.parse
import urllib.request
from collections import defaultdict
from html import unescape

BASE = "http://127.0.0.1"
TIMEOUT = 25

MAIN_PAGES = [
    ("/", "Home"),
    ("/quienes-somos/", "Quiénes somos"),
    ("/distintivos/", "Distintivos"),
    ("/sermones/", "Sermones"),
    ("/articulos/", "Artículos"),
]

CONTENT_CHECKS = [
    ("http_500", lambda h, code: code >= 500),
    ("http_404", lambda h, code: code == 404),
    ("http_error", lambda h, code: code >= 400),
    ("tiny_page", lambda h, code: code == 200 and len(h) < 30000),
    ("lorem_ipsum", lambda h, code: bool(re.search(r"lorem ipsum|sed ut perspiciatis", h, re.I))),
    ("no_image_placeholder", lambda h, code: "no-image.png" in h),
    ("raw_brizy_tags", lambda h, code: "brizy_dc_post_loop" in h or "{{brizy_dc_post" in h),
    ("wp_critical_error", lambda h, code: "error crítico" in h.lower() or "critical error" in h.lower()),
    ("old_lab_ip", lambda h, code: "98.81.14.242" in h),
    ("author_in_dist_cards", lambda h, code: bool(
        re.search(r'data-ibvp-distintivos-list[\s\S]{0,4000}?Rodrigo', h, re.I)
        or re.search(r'data-brz-custom-id="tdU8tPgamQsv"[\s\S]{0,4000}?Rodrigo', h, re.I)
        or re.search(r'data-brz-custom-id="cGZTgCIqckLM"[\s\S]{0,4000}?Rodrigo', h, re.I)
        or re.search(r'data-brz-custom-id="pJFCimUUmZgk"[\s\S]{0,4000}?Rodrigo', h, re.I)
    )),
    ("author_in_article_cards", lambda h, code: "ibvp-article-card__author" in h),
    ("broken_pdf_link", lambda h, code: bool(re.search(r'href="[^"]*wp-content/uploads/2021/01/[^"]*\.pdf"[^>]*>(?!.*su_button)', h, re.I))),
]

ORTHography = [
    (r"\bQuienes Somos\b", "Falta ¿ y tilde"),
    (r"\bEn Que Creemos\b", "Falta ¿ y tildes"),
    (r"\bRodrigo Avila\b", "Falta tilde en Ávila"),
    (r"IGLESIA BIBLICA VALPARAISO", "Falta tildes en hero"),
    (r"Otro sitio de WordPress", "Meta descripción por defecto"),
    (r"© 2021-2024", "Copyright desactualizado"),
]


def fetch(url: str) -> tuple[int, str, str | None]:
    try:
        req = urllib.request.Request(url, headers={"User-Agent": "IBVP-Audit/1.0"})
        with urllib.request.urlopen(req, timeout=TIMEOUT) as resp:
            body = resp.read().decode("utf-8", "replace")
            return resp.status, body, None
    except urllib.error.HTTPError as exc:
        try:
            body = exc.read().decode("utf-8", "replace")
        except Exception:
            body = ""
        return exc.code, body, str(exc)
    except Exception as exc:
        return 0, "", str(exc)


def normalize_url(href: str, page_url: str) -> str | None:
    href = unescape(href.strip())
    if not href or href.startswith(("#", "mailto:", "tel:", "javascript:")):
        return None
    if href.startswith("//"):
        return "http:" + href
    if href.startswith("http://") or href.startswith("https://"):
        parsed = urllib.parse.urlparse(href)
        if parsed.netloc not in ("127.0.0.1", "localhost", "98.93.93.128"):
            return href
        return urllib.parse.urlunparse(parsed._replace(netloc="127.0.0.1", scheme="http"))
    if href.startswith("/"):
        return BASE + href
    return urllib.parse.urljoin(page_url, href)


def extract_links(html: str, page_url: str) -> list[str]:
    links: list[str] = []
    for href in re.findall(r"""href=["']([^"'#]+)["']""", html, re.I):
        url = normalize_url(href, page_url)
        if url:
            links.append(url)
    return links


def get_wp_slugs() -> list[tuple[str, str, str]]:
    try:
        out = subprocess.check_output(["sudo", "php", "/tmp/list-wp-slugs.php"], text=True, timeout=90)
    except Exception as exc:
        print("WARN: no se pudieron listar slugs WP:", exc, file=sys.stderr)
        return []
    rows = []
    for line in out.splitlines():
        parts = line.split("\t", 2)
        if len(parts) == 3:
            rows.append((parts[0], parts[1], parts[2]))
    return rows


def audit_page(path: str, label: str) -> dict:
    url = BASE + path if path.startswith("/") else path
    code, html, err = fetch(url)
    issues = []
    if err and code == 0:
        issues.append(f"fetch_error: {err}")
    for name, fn in CONTENT_CHECKS:
        if fn(html, code):
            issues.append(name)
    ortho = []
    for pattern, msg in ORTHography:
        if re.search(pattern, html, re.I):
            ortho.append(msg)
    return {
        "url": url,
        "path": path,
        "label": label,
        "status": code,
        "size": len(html),
        "issues": issues,
        "orthography": ortho,
        "links": extract_links(html, url),
    }


def main() -> int:
    report: dict = {
        "pages": [],
        "link_checks": [],
        "summary": defaultdict(int),
    }

    # 1) Páginas principales
    seen_paths: set[str] = set()
    queue: list[tuple[str, str]] = list(MAIN_PAGES)

    # 2) Todas las URLs publicadas en WP
    for ptype, slug, title in get_wp_slugs():
        path = f"/{slug}/"
        if path not in seen_paths:
            queue.append((path, f"{ptype}:{title[:50]}"))

    # Auditar páginas
    page_results = []
    for path, label in queue:
        if path in seen_paths:
            continue
        seen_paths.add(path)
        result = audit_page(path, label)
        page_results.append(result)
        for issue in result["issues"]:
            report["summary"][issue] += 1

    report["pages"] = sorted(page_results, key=lambda x: x["path"])

    # 3) Verificar enlaces únicos desde páginas auditadas
    all_links: dict[str, set[str]] = defaultdict(set)
    for page in page_results:
        for link in page["links"]:
            if link.startswith(BASE):
                all_links[link].add(page["path"])

    link_rows = []
    ignore_link_patterns = (
        "/wp-json/",
        "/xmlrpc.php",
        "/comments/feed/",
        "/feed/",
        "?p=",
    )
    for link in sorted(all_links):
        if any(p in link for p in ignore_link_patterns):
            continue
        code, html, err = fetch(link)
        issues = []
        if code >= 400 or code == 0:
            issues.append("broken_link")
        if code == 200 and len(html) < 10000 and "/wp-content/" not in link:
            issues.append("suspicious_small_page")
        if code == 200 and ("error crítico" in html.lower() or "critical error" in html.lower()):
            issues.append("destination_error")
        link_rows.append({
            "url": link,
            "status": code,
            "size": len(html),
            "from": sorted(all_links[link])[:5],
            "issues": issues,
        })
        for issue in issues:
            report["summary"][f"link_{issue}"] += 1

    report["link_checks"] = link_rows

    # Salida legible
    print("=" * 72)
    print("AUDITORÍA LAB IBVP")
    print("=" * 72)

    failing_pages = [p for p in page_results if p["issues"] or p["status"] != 200]
    print(f"\nPáginas auditadas: {len(page_results)}")
    print(f"Páginas con problemas: {len(failing_pages)}")
    print(f"Enlaces verificados: {len(link_rows)}")
    broken_links = [l for l in link_rows if l["issues"]]
    print(f"Enlaces rotos/sospechosos: {len(broken_links)}")

    if failing_pages:
        print("\n--- PÁGINAS CON PROBLEMAS ---")
        for p in failing_pages:
            print(f"\n[{p['status']}] {p['path']} ({p['label']}) — {p['size']} bytes")
            if p["issues"]:
                print("  Issues:", ", ".join(p["issues"]))
            if p["orthography"]:
                print("  Ortografía:", "; ".join(p["orthography"]))

    if broken_links:
        print("\n--- ENLACES ROTOS ---")
        for l in broken_links[:40]:
            print(f"[{l['status']}] {l['url']}")
            print(f"  desde: {', '.join(l['from'][:3])}")

    ortho_pages = [p for p in page_results if p["orthography"]]
    if ortho_pages:
        print("\n--- ORTOGRAFÍA / TEXTOS ---")
        for p in ortho_pages:
            print(f"{p['path']}: {'; '.join(p['orthography'])}")

    print("\n--- RESUMEN ISSUES ---")
    for key, count in sorted(report["summary"].items(), key=lambda x: -x[1]):
        print(f"  {key}: {count}")

    out_path = "/tmp/ibvp-full-audit.json"
    with open(out_path, "w", encoding="utf-8") as f:
        json.dump(report, f, ensure_ascii=False, indent=2)
    print(f"\nJSON: {out_path}")

    return 1 if failing_pages or broken_links else 0


if __name__ == "__main__":
    sys.exit(main())
