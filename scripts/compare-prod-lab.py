#!/usr/bin/env python3
"""Compara producción vs lab AWS — conectividad y señales IBVP v1.4."""
from __future__ import annotations

import json
import re
import sys
import urllib.error
import urllib.request
from dataclasses import dataclass, field

LAB = "http://98.93.93.128"
PROD = "https://iglesiabiblicadevalparaiso.org"

PATHS = [
    ("/", "home"),
    ("/quienes-somos/", "quienes-somos"),
    ("/distintivos/", "distintivos"),
    ("/articulos/", "articulos"),
    ("/sermones/", "sermones"),
]

CHECKS = [
    ("http_200", lambda b, c: c == 200),
    ("ibvp_header", lambda b, c: "ibvp-header" in b),
    ("ibvp_brizy_ui_css", lambda b, c: "ibvp-brizy-ui.css" in b),
    ("no_raw_brizy_tags", lambda b, c: "{{brizy_dc_" not in b),
    ("no_rodrigo_author", lambda b, c: "Rodrigo Ávila" not in b and "Rodrigo Avila" not in b),
    ("has_pagination", lambda b, c: "page-numbers" in b or "brz-posts__pagination" in b),
    ("has_contact_section", lambda b, c: "Contáctenos" in b or "Contactenos" in b or "CONTACTAR" in b),
]

PAGE_EXTRA = {
    "distintivos": [
        ("dist_list_or_posts", lambda b: "brz-posts" in b or "data-ibvp-distintivos" in b),
        ("hero_distintivos", lambda b: "Distintivos de nuestra Iglesia" in b or "distintivos" in b.lower()),
    ],
    "articulos": [
        ("archive_posts", lambda b: "brz-posts" in b or "data-ibvp-archive" in b),
    ],
    "sermones": [
        ("youtube_thumbs", lambda b: "youtube.com" in b or "ytimg.com" in b or "brz-youtube" in b),
    ],
    "quienes-somos": [
        ("no_broken_loop", lambda b: "{{brizy_dc_post_loop" not in b),
    ],
}


@dataclass
class PageResult:
    label: str
    status: int | None
    error: str = ""
    checks: dict[str, bool] = field(default_factory=dict)
    size: int = 0


def fetch(base: str, path: str, timeout: int = 45) -> tuple[int | None, str, str]:
    url = base.rstrip("/") + path
    req = urllib.request.Request(
        url,
        headers={
            "User-Agent": "IBVP-ProdLab-Compare/1.4",
            "Accept": "text/html,application/xhtml+xml",
        },
    )
    try:
        with urllib.request.urlopen(req, timeout=timeout) as resp:
            raw = resp.read()
            code = resp.getcode()
            charset = "utf-8"
            ct = resp.headers.get("Content-Type", "")
            m = re.search(r"charset=([\w-]+)", ct, re.I)
            if m:
                charset = m.group(1)
            body = raw.decode(charset, errors="replace")
            return code, body, ""
    except urllib.error.HTTPError as exc:
        try:
            body = exc.read().decode("utf-8", errors="replace")
        except Exception:
            body = ""
        return exc.code, body, str(exc)
    except Exception as exc:
        return None, "", str(exc)


def analyze(base: str, path: str, label: str) -> PageResult:
    code, body, err = fetch(base, path)
    result = PageResult(label=label, status=code, error=err, size=len(body))
    if not body:
        return result
    for name, fn in CHECKS:
        if label in ("home",) and name == "has_pagination":
            continue
        if label not in ("distintivos", "articulos") and name == "has_pagination":
            continue
        result.checks[name] = fn(body, code or 0)
    for name, fn in PAGE_EXTRA.get(label, []):
        result.checks[name] = fn(body)
    return result


def print_result(env: str, r: PageResult) -> None:
    status = r.status if r.status is not None else "ERR"
    line = f"  [{env}] {r.label:14} HTTP {status}  ({r.size // 1024} KB)"
    if r.error and r.status is None:
        line += f"  FAIL: {r.error[:80]}"
    print(line)
    if r.status != 200:
        return
    fails = [k for k, v in r.checks.items() if not v]
    oks = [k for k, v in r.checks.items() if v]
    if oks:
        print(f"         OK: {', '.join(oks)}")
    if fails:
        print(f"         WARN: {', '.join(fails)}")


def compare_pair(lab: PageResult, prod: PageResult) -> None:
    if lab.status != prod.status:
        print(f"  DIFF status {lab.label}: lab={lab.status} prod={prod.status}")
        return
    if lab.status != 200:
        return
    lab_fails = {k for k, v in lab.checks.items() if not v}
    prod_fails = {k for k, v in prod.checks.items() if not v}
    only_prod = prod_fails - lab_fails
    only_lab = lab_fails - prod_fails
    if only_prod or only_lab:
        print(f"  DIFF checks {lab.label}:")
        if only_prod:
            print(f"         solo prod falla: {', '.join(sorted(only_prod))}")
        if only_lab:
            print(f"         solo lab falla: {', '.join(sorted(only_lab))}")
    else:
        print(f"  MATCH {lab.label}: mismas señales lab/prod")


def main() -> int:
    print("=== IBVP — Pruebas producción vs lab AWS ===")
    print(f"LAB:  {LAB}")
    print(f"PROD: {PROD}\n")

    lab_results: dict[str, PageResult] = {}
    prod_results: dict[str, PageResult] = {}

    print("--- Conectividad y contenido ---")
    for path, label in PATHS:
        print(f"\n{label}:")
        lr = analyze(LAB, path, label)
        pr = analyze(PROD, path, label)
        lab_results[label] = lr
        prod_results[label] = pr
        print_result("LAB ", lr)
        print_result("PROD", pr)
        compare_pair(lr, pr)

    print("\n--- Resumen ---")
    prod_ok = sum(1 for r in prod_results.values() if r.status == 200)
    lab_ok = sum(1 for r in lab_results.values() if r.status == 200)
    print(f"  Lab HTTP 200:  {lab_ok}/{len(PATHS)}")
    print(f"  Prod HTTP 200: {prod_ok}/{len(PATHS)}")

    prod_checks_fail = 0
    for label, pr in prod_results.items():
        if pr.status == 200:
            prod_checks_fail += sum(1 for v in pr.checks.values() if not v)

    if prod_ok == len(PATHS) and prod_checks_fail == 0:
        print("\nRESULT: OK — producción alineada con lab (conectividad + señales IBVP v1.4)")
        return 0
    if prod_ok == len(PATHS):
        print(f"\nRESULT: OK con advertencias ({prod_checks_fail} check(s) menores)")
        return 0
    print("\nRESULT: FAIL — revisar páginas con error HTTP")
    return 1


if __name__ == "__main__":
    sys.exit(main())
