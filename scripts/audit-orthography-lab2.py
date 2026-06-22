#!/usr/bin/env python3
"""Extrae textos clave del lab para auditoría ortográfica."""
import re
import urllib.request

BASE = "http://98.93.93.128"
PATHS = [
    "/",
    "/quienes-somos/",
    "/distintivos/",
    "/sermones/",
    "/divorcio-y-nuevo-matrimonio/",
    "/el-catolicismo-romano/",
]

def fetch(path):
    req = urllib.request.Request(BASE + path, headers={"User-Agent": "Mozilla/5.0"})
    with urllib.request.urlopen(req, timeout=30) as r:
        return r.status, r.read().decode("utf-8", "replace")

def strip_tags(html):
    html = re.sub(r"<script[\s\S]*?</script>", " ", html, flags=re.I)
    html = re.sub(r"<style[\s\S]*?</style>", " ", html, flags=re.I)
    text = re.sub(r"<[^>]+>", " ", html)
    text = re.sub(r"\s+", " ", text)
    return text.strip()

issues = []

def check(page, text):
    rules = [
        ("¿Quienes Somos?", "Menú: falta tilde → ¿Quiénes Somos?"),
        ("¿En Que Creemos?", "Menú: falta tilde → ¿En Qué Creemos?"),
        ("IGLESIA BIBLICA VALPARAISO", "Hero home: sin tildes → Iglesia Bíblica de Valparaíso"),
        ("Otro sitio de WordPress", "Meta SEO placeholder (Yoast)"),
        ("2021-2024", "Copyright desactualizado → 2021-2026"),
        ("2021–2024", "Copyright desactualizado → 2021-2026"),
        ("Lorem ipsum", "Texto placeholder sin reemplazar"),
        ("Valparaiso", "Ciudad sin tilde (en texto visible, no URL)"),
        ("Biblica", "Sin tilde → Bíblica"),
        ("biblicos", "Sin tilde → bíblicos"),
        ("biblico", "Sin tilde → bíblico"),
        ("Contactenos", "Sin tilde → Contáctenos"),
        ("Ubicacion", "Sin tilde → Ubicación"),
        ("teolog", "Posible falta de tilde (teológ…)"),
        ("Evangelizacion", "Sin tilde → Evangelización"),
        ("membresia", "Sin tilde → membresía"),
        ("soberania", "Sin tilde → soberanía"),
        ("catolicismo", "Sin tilde → catolicismo (Católico)"),
        ("Rodrigo Avila", "Apellido sin tilde → Rodrigo Ávila"),
        ("AVILA", "Apellido en mayúsculas sin tilde"),
        ("Estudio Biblico", "Sin tilde → Estudio Bíblico"),
        ("Servicio Dominical", "Revisar si debe ser «Servicio dominical» (estilo)"),
    ]
    for needle, msg in rules:
        if needle.lower() in text.lower() if needle in ("biblico", "biblicos", "membresia", "soberania", "catolicismo", "teolog") else needle in text:
            issues.append((page, needle, msg))

for path in PATHS:
    try:
        status, html = fetch(path)
        text = strip_tags(html)
        print(f"\n=== {path} ({status}) ===")
        # headings / menu
        for m in re.finditer(r"ibvp-header__link-label[^>]*>([^<]+)", html):
            print(f"  MENU: {m.group(1)}")
        for m in re.finditer(r"<title>([^<]+)</title>", html, re.I):
            print(f"  TITLE: {m.group(1)}")
        check(path, text)
        check(path, html)
        # sample phrases
        for phrase in ["Contáctenos", "Contáctenos", "Ubicación", "Reuniones", "Estudio", "Domingo", "Bíblico", "Biblico"]:
            if phrase in text or phrase in html:
                pass
    except Exception as e:
        print(f"\n=== {path} ERROR: {e} ===")

print("\n\n=== HALLAZGOS ===")
seen = set()
for page, needle, msg in issues:
    k = (page, msg)
    if k in seen:
        continue
    seen.add(k)
    print(f"  {page}: {msg}")
