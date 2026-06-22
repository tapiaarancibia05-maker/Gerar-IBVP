#!/usr/bin/env python3
"""Audita ortografía en páginas del lab IBVP."""
from __future__ import annotations

import html
import re
import sys
import urllib.request
from html.parser import HTMLParser

BASE = "http://98.93.93.128"
PAGES = [
    ("/", "Home"),
    ("/quienes-somos/", "Quiénes somos"),
    ("/distintivos/", "Distintivos"),
    ("/sermones/", "Sermones"),
    ("/divorcio-y-nuevo-matrimonio/", "Artículo ejemplo"),
]

# Patrones sospechosos: (regex, descripción, sugerencia)
CHECKS = [
    (r"¿Quienes Somos\?", "Falta tilde en Quiénes", "¿Quiénes Somos?"),
    (r"¿En Que Creemos\?", "Falta tilde en Qué", "¿En Qué Creemos?"),
    (r"\bEn Que Creemos\b", "Falta tilde en Qué (sin ¿)", "En Qué Creemos"),
    (r"\bQuienes Somos\b", "Falta tilde en Quiénes (sin ¿)", "Quiénes Somos"),
    (r"\bBiblica\b", "Falta tilde en Bíblica", "Bíblica"),
    (r"\bValaparaiso\b", "Ortografía incorrecta", "Valparaíso"),
    (r"\bbiblicos\b", "Falta tilde", "bíblicos"),
    (r"\bbiblico\b", "Falta tilde", "bíblico"),
    (r"\bBautisos\b", "Posible error (Bautismos?)", "revisar contexto"),
    (r"Lorem ipsum", "Texto placeholder", "reemplazar"),
    (r"2021-2024", "Copyright desactualizado", "2021-2026"),
    (r"2021–2024", "Copyright desactualizado", "2021-2026"),
    (r"Otro sitio de WordPress", "Meta description placeholder", "personalizar"),
    (r"\bContactenos\b", "Falta tilde", "Contáctenos"),
    (r"\bUbicacion\b", "Falta tilde", "Ubicación"),
    (r"\bReuniones\b", "Falta tilde (si es sustantivo)", "Reuniones → Reuniones (Reuniones sin tilde es correcto; Reunión sí lleva)"),
    (r"\bServicio Dominical\b", "OK si es nombre propio de bloque"),
    (r"\bdominical\b", "minúscula ok en contexto"),
    (r"\bteolog", "Palabra sin tilde teológ-", "teológ…"),
    (r"\bEvangelizacion\b", "Falta tilde", "Evangelización"),
    (r"\bMatrimonio y Sexualidad\b", "OK"),
    (r"\bmembresia\b", "Falta tilde", "membresía"),
    (r"\bsoberania\b", "Falta tilde", "soberanía"),
    (r"\bsuficiencia\b", "OK con tilde si aparece sin: suficiencia"),
    (r"\bCatolicismo\b", "Falta tilde", "Catolicismo → Catolicismo (Católico)"),
    (r"\bcatolicismo\b", "Falta tilde", "catolicismo → catolicismo"),
    (r"\bBautismo\b", "OK"),
    (r" \? ", "Espacio antes de interrogación", "unir"),
    (r"iglesiabiblicadevalparaiso", "Dominio sin tilde (normal en URL)"),
    (r"\bPastor\b", "OK"),
    (r"\bAVILA\b", "Mayúsculas nombre", "Ávila"),
    (r"\bRodrigo Avila\b", "Falta tilde en apellido", "Rodrigo Ávila"),
    (r"\bAVILA, Rodrigo\b", "Falta tilde", "Ávila, Rodrigo"),
    (r"\|", "Separador pipe en títulos", "revisar si debe ser |"),
    (r" I ", "Posible I romano vs separador", "revisar títulos sermones"),
]


class TextExtractor(HTMLParser):
    def __init__(self) -> None:
        super().__init__()
        self.parts: list[str] = []
        self.skip = False

    def handle_starttag(self, tag: str, attrs) -> None:
        if tag in ("script", "style", "noscript"):
            self.skip = True

    def handle_endtag(self, tag: str) -> None:
        if tag in ("script", "style", "noscript"):
            self.skip = False

    def handle_data(self, data: str) -> None:
        if not self.skip:
            t = data.strip()
            if t:
                self.parts.append(t)


def fetch(path: str) -> tuple[int, str]:
    url = BASE + path
    req = urllib.request.Request(url, headers={"User-Agent": "IBVP-orthography-audit/1.0"})
    try:
        with urllib.request.urlopen(req, timeout=30) as resp:
            return resp.status, resp.read().decode("utf-8", errors="replace")
    except Exception as exc:
        return 0, str(exc)


def clean_text(raw_html: str) -> str:
    p = TextExtractor()
    p.feed(raw_html)
    text = "\n".join(p.parts)
    text = html.unescape(text)
    text = re.sub(r"\s+", " ", text)
    return text


def main() -> None:
    all_issues: list[tuple[str, str, str, str]] = []

    for path, name in PAGES:
        status, body = fetch(path)
        print(f"\n{'='*60}\n{name} ({path}) HTTP {status}\n{'='*60}")
        if status != 200:
            print(f"  No se pudo auditar: {body[:200]}")
            continue

        text = clean_text(body)
        # Muestras de texto visible (primeros fragmentos útiles)
        snippets = []
        for chunk in re.split(r"(?<=[.!?])\s+", text):
            c = chunk.strip()
            if len(c) > 25 and not c.startswith("http"):
                snippets.append(c)
        print("Texto visible (muestra):")
        for s in snippets[:12]:
            print(f"  · {s[:140]}{'…' if len(s)>140 else ''}")

        for pattern, desc, suggestion in CHECKS:
            for m in re.finditer(pattern, text, re.I if "bíblic" in pattern else 0):
                matched = m.group(0)
                if pattern == r"iglesiabiblicadevalparaiso":
                    continue  # dominio OK
                if pattern == r"\bReuniones\b":
                    continue  # Reuniones plural no lleva tilde
                if pattern == r"\bServicio Dominical\b":
                    continue
                if pattern == r"\bdominical\b":
                    continue
                if pattern == r"\bMatrimonio y Sexualidad\b":
                    continue
                if pattern == r"\bBautismo\b":
                    continue
                if pattern == r"\bPastor\b":
                    continue
                if pattern == r"\|":
                    continue
                all_issues.append((name, matched, desc, suggestion))

    print(f"\n\n{'#'*60}\nRESUMEN DE HALLAZGOS\n{'#'*60}")
    if not all_issues:
        print("No se detectaron patrones conocidos.")
    else:
        seen = set()
        for page, matched, desc, suggestion in all_issues:
            key = (page, matched, desc)
            if key in seen:
                continue
            seen.add(key)
            print(f"  [{page}] «{matched}» — {desc} → {suggestion}")

    # Header/menu específico del mu-plugin
    print("\n--- Fuentes en código (mu-plugins) ---")
    header = (Path(__file__).resolve().parents[1] / "deploy/wordpress/mu-plugins/ibvp-site-header.php")
    if header.exists():
        h = header.read_text(encoding="utf-8")
        for pattern, desc, suggestion in CHECKS[:4]:
            if re.search(pattern, h):
                print(f"  ibvp-site-header.php: {desc} → {suggestion}")


if __name__ == "__main__":
    from pathlib import Path
    main()
