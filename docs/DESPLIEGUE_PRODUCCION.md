# Despliegue a producción — IBVP v1.4

> **Dominio:** https://iglesiabiblicadevalparaiso.org  
> **Ruta WordPress:** `/home4/iglesi22/public_html/`  
> **Estado:** **desplegado** en producción (2026-06-20) — paquete en `deploy/production/release-v1.4/`  
> **Referencia lab validado:** http://98.93.93.128/ (tag Git `v1.4`)

---

## Resumen de lo que se subirá

| Componente | Archivos | Efecto |
|------------|----------|--------|
| Parche Brizy 2.7 + Pro 2.4 | `patch-brizy-ibvp.php` | Corrige HTTP 500 y tags `{{brizy_dc_*}}` |
| Mu-plugins IBVP v1.4 | `mu-plugins/*` | Listados, cabecera, PDFs, YouTube, formularios, SMTP |
| Formularios CONTACTAR | `configure-ibvp-contact-forms.php` | Integración WordPress → correo institucional |
| PDFs por slug | `fix-pdf-symlinks.sh` | Enlaces «Descargar PDF» en artículos |
| Shortcodes Ultimate | `activate-shortcodes.php` | Botones `[su_button]` en artículos |
| SMTP (opcional) | `ibvp-smtp-secrets.php` | Envío real de correos vía Gmail App Password |

Los mu-plugins aplican correcciones **en tiempo de ejecución** (filtros `the_content` / `brizy_content`). No es obligatorio recompilar `/distintivos/` (página 5673); hacerlo con `savePost()` puede **corromper** la meta Brizy.

---

## IDs de páginas Brizy (lab = producción)

| ID | Slug | Notas al desplegar |
|----|------|-------------------|
| 4068 | `quienes-somos` | Recompilar OK |
| 5673 | `distintivos` | **No** usar `savePost()` ni `compile_page()` salvo emergencia |
| 2105 | `sermones` | Recompilar OK |
| 5711 | `articulos` | Recompilar OK |

---

## Pre-requisitos (antes del día del despliegue)

- [ ] Ventana de mantenimiento acordada (15–30 min)
- [ ] Acceso cPanel Terminal o SSH + FTP
- [ ] `credentials.local.json` configurado (ver `credentials.local.json.example`)
- [ ] Backup FTP + BD del día (ver `backups/README.md`)
- [ ] Lab verificado: `/distintivos/`, `/articulos/`, `/sermones/`, `/quienes-somos/` OK
- [ ] Decidir correo formulario: `iglesiabiblicavalpo@gmail.com` (recomendado)
- [ ] Si se usa SMTP: crear App Password de Google y `ibvp-smtp-secrets.php` en servidor

---

## Paso 0 — Generar paquete local (ya hecho o repetir)

```powershell
cd "C:\Users\tapia\Documentos\Gerar"
powershell -ExecutionPolicy Bypass -File deploy/production/package-v1.4.ps1
```

Salida: `deploy/production/release-v1.4/` y `deploy/production/release-v1.4.zip`

---

## Paso 1 — Backup producción (obligatorio)

```powershell
cd "C:\Users\tapia\Documentos\Gerar"
python scripts/backup-wordpress-ftp.py --output backups/2026-06-03-wordpress-pre-v1.4
```

En cPanel → phpMyAdmin → exportar BD `iglesi22_prod_ibvalparaiso` → guardar como `backups/production-dump-2026-06-03.sql` (local, gitignored).

---

## Paso 2 — Subir archivos (FTP / Administrador de archivos)

Subir **solo** el contenido de `release-v1.4/`:

| Origen local | Destino en servidor |
|--------------|---------------------|
| `mu-plugins/*` | `wp-content/mu-plugins/` |
| `patch-brizy-ibvp.php` | raíz `public_html/` |
| `configure-ibvp-contact-forms.php` | raíz (temporal) |
| `activate-shortcodes.php` | raíz (temporal) |
| `fix-pdf-symlinks.sh` | raíz (temporal) |
| `post-deploy-verify.php` | raíz (temporal) |
| `ibvp-smtp-secrets.php` | `wp-content/mu-plugins/` (si aplica; **no** commitear) |

Alternativa automatizada (solo simulación por defecto):

```powershell
python deploy/production/upload-via-ftp.py --dry-run
# Cuando estés listo:
# python deploy/production/upload-via-ftp.py --execute
```

---

## Paso 3 — Ejecutar en Terminal cPanel

```bash
cd /home4/iglesi22/public_html

# 3a) Parche Brizy (compatibilidad 2.7 + Pro 2.4)
php patch-brizy-ibvp.php
rm patch-brizy-ibvp.php

# 3b) Formularios → correo institucional
php configure-ibvp-contact-forms.php
rm configure-ibvp-contact-forms.php

# 3c) Shortcodes Ultimate
php activate-shortcodes.php
rm activate-shortcodes.php

# 3d) Symlinks PDF
sed -i 's/\r$//' fix-pdf-symlinks.sh
bash fix-pdf-symlinks.sh
rm fix-pdf-symlinks.sh

# 3e) Verificación
php post-deploy-verify.php
rm post-deploy-verify.php
```

O ejecutar todo el bloque anterior con el script maestro:

```bash
bash run-production-deploy.sh
```

---

## Paso 4 — Verificación manual (checklist)

Abrir en navegador (incógnito + Ctrl+F5):

| URL | Esperado |
|-----|----------|
| `/` | HTTP 200 |
| `/quienes-somos/` | Sin tags `{{brizy_dc_` |
| `/distintivos/` | 5 tarjetas horizontales, paginación, sin Lorem en hero |
| `/articulos/` | Tarjetas B/N, paginación, sin «Rodrigo Ávila» |
| `/sermones/` | Grid YouTube, miniaturas visibles |
| Artículo con PDF | Botón Descargar funciona |
| Formulario CONTACTAR | Envía sin error JS (correo depende de SMTP) |

Log de errores:

```text
/home4/iglesi22/public_html/error_log
```

---

## Rollback

1. Restaurar `backups/2026-06-03-wordpress-pre-v1.4/` por FTP
2. Restaurar dump MySQL del mismo día
3. O eliminar mu-plugins IBVP de `wp-content/mu-plugins/` y revertir parche Brizy desde backup del 2026-06-16

---

## Después del despliegue

- [ ] Actualizar `BITACORA.md` con fecha y resultado
- [ ] Marcar pendiente #1 en `PENDIENTES.md` como hecho
- [ ] Planificar Fase B: actualizar Brizy Pro desde licencia (`docs/FIX_BRIZY_PRODUCCION.md`)
- [ ] Probar formulario CONTACTAR con correo real (configurar SMTP si `wp_mail` falla)

---

## Archivos de referencia

| Archivo | Uso |
|---------|-----|
| `deploy/production/CHECKLIST.md` | Lista imprimible |
| `deploy/production/release-v1.4/MANIFEST.txt` | Inventario del paquete |
| `docs/FIX_BRIZY_PRODUCCION.md` | Detalle parche Brizy + rollback |
| `backups/SESSION_2026-06-03_v1.4.md` | Estado del lab al cerrar v1.4 |
