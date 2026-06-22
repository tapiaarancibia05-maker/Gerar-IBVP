#!/usr/bin/env python3
"""Informe conectividad producción vs lab (Chrome UA)."""
import urllib.request

UA = "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/120.0.0.0"
PATHS = ["/", "/quienes-somos/", "/distintivos/", "/articulos/", "/sermones/"]


def fetch(base: str, path: str) -> tuple[int, str]:
    req = urllib.request.Request(base + path, headers={"User-Agent": UA})
    with urllib.request.urlopen(req, timeout=45) as r:
        return r.getcode(), r.read().decode("utf-8", errors="replace")


def markers(body: str) -> dict[str, bool]:
    return {
        "header_ibvp": "ibvp-header" in body,
        "brizy_root": "brz-root__container" in body,
        "posts_grid": "brz-posts" in body,
        "pagination": "page-numbers" in body,
        "contactar": "CONTACTAR" in body,
        "slider_home": "brz-slick-slider" in body,
        "theme_nivaro": "wp-block-navigation" in body,
        "raw_brizy_tags": "{{brizy_dc_" in body,
    }


def main() -> None:
    lab = "http://98.93.93.128"
    prod = "https://iglesiabiblicadevalparaiso.org"
    print("INFORME PROD vs LAB (User-Agent Chrome)\n")
    print(f"{'Pagina':<18} {'Lab':>6} {'Prod':>6}  Alineacion")
    print("-" * 60)
    for path in PATHS:
        lc, lb = fetch(lab, path)
        pc, pb = fetch(prod, path)
        lm, pm = markers(lb), markers(pb)
        key = ["header_ibvp", "brizy_root", "posts_grid", "pagination", "contactar"]
        if path == "/":
            key = ["header_ibvp", "slider_home", "theme_nivaro", "contactar"]
        match = all(lm.get(k) == pm.get(k) for k in key if lm.get(k) or pm.get(k))
        status = "OK" if lc == 200 and pc == 200 and match else "DIFF"
        print(f"{path:<18} {lc:>6} {pc:>6}  {status}")
        for k in key:
            lv, pv = lm.get(k, False), pm.get(k, False)
            if lv != pv:
                print(f"    - {k}: lab={lv} prod={pv}")
        if pm.get("raw_brizy_tags"):
            print("    - WARN prod tiene tags Brizy crudos")
        if path == "/distintivos/" and not pm.get("brizy_root"):
            print("    - FAIL prod sin contenido Brizy en distintivos")
    print("\nURLs produccion:")
    for path in PATHS:
        print(f"  https://iglesiabiblicadevalparaiso.org{path}")


if __name__ == "__main__":
    main()
