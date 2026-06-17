# Proyecto — Gerar / Iglesia Bíblica de Valparaíso

## Datos generales

| Campo | Valor |
|-------|-------|
| Nombre | Mejora web — Iglesia Bíblica de Valparaíso (IBVP) |
| Cliente / contexto | Iglesia Bíblica de Valparaíso |
| Sitio actual | https://iglesiabiblicadevalparaiso.org/ |
| Carpeta trabajo | `C:\Users\tapia\Documentos\Gerar` |
| Fecha inicio | 2026-06-15 |

## Objetivo

Mejorar la presencia web de la Iglesia Bíblica de Valparaíso: estabilidad, navegación, contenido doctrinal y de sermones, contacto y diseño actualizado, manteniendo el mensaje bíblico y la información de cultos (Teatro IPA, Condell 1345).

## Situación actual (auditoría 2026-06-15)

- **Home funciona; el resto de páginas devuelve error 500.**
- Menú «¿En qué creemos?» apunta a URL inexistente (404).
- Stack: WordPress 6.9.4 + tema Nivaro + Brizy.

Detalle completo: [`docs/AUDITORIA_SITIO_IBVP.md`](docs/AUDITORIA_SITIO_IBVP.md)

## Alcance propuesto (borrador)

- **Incluye:** diagnóstico, rediseño UX, páginas esenciales (inicio, quiénes somos, doctrina, sermones, contacto), corrección de enlaces, SEO básico, responsive.
- **Por definir:** formulario contacto, integración YouTube, blog/artículos, autogestión por la iglesia.
- **No incluye (por ahora):** tienda, membresía, streaming en vivo.

## Stack previsto

| Opción | Stack | Estado |
|--------|-------|--------|
| Mockup cliente | HTML/CSS/JS estático en `src/mockup/` | **Listo para demo local** |
| Producción | Por definir (WP reparado / WP nuevo / Astro) | Pendiente |

## Mockup local

```powershell
cd "C:\Users\tapia\Documentos\Gerar\src\mockup"
python -m http.server 5500
# → http://localhost:5500
```

Ver `src/mockup/README.md`

## Repositorio

| Campo | Valor |
|-------|-------|
| Remoto Git | https://github.com/critapiaa-beep/Gerar-IBVP *(crear)* |
| Rama principal | `main` |

## Referencias

- [Sitio actual](https://iglesiabiblicadevalparaiso.org/)
- Auditoría: `docs/AUDITORIA_SITIO_IBVP.md`
