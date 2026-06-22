# Bitácora — Proyecto Gerar (IBVP)

> **Sitio:** Iglesia Bíblica de Valparaíso  
> **Lab AWS:** http://98.93.93.128/ (ver `deploy/aws/LAB_IP`)  
> **Repo:** https://github.com/critapiaa-beep/Gerar-IBVP  
> **Relacionado:** `PENDIENTES.md`, `docs/FIX_BRIZY_PRODUCCION.md`

---

## Objetivo de esta bitácora

Registrar cambios técnicos, decisiones y validaciones del laboratorio WordPress/Brizy para restaurar y mejorar el sitio IBVP sin perder trazabilidad.

---

## Sesión 2026-06-03 — Release v1.4 (lab AWS — listados y layout Brizy)

### Resumen

Corrección integral de listados de posts en `/distintivos/`, `/articulos/` y `/sermones/`: tarjetas unificadas (imagen B/N, título morado, fecha, extracto), eliminación de autor «Rodrigo Ávila», paginación centrada, reparación de HTML roto que desorganizaba la grilla y afectaba secciones Reuniones/Ubicación/Contáctenos. Respaldo de cierre con BD lab y tag Git `v1.4`.

| Cambio | Evidencia | Impacto | Estado |
|--------|-----------|---------|--------|
| Normalización cierres `</div>` en filas de posts | `ibvp-brizy-downloads.php` v1.5.10 — `normalize_posts_row_column_closes()` | Columna texto como hermana de imagen (~259px + ~821px); corrige 3 o 7+ cierres erróneos | validado |
| Eliminación reparación errónea por request | Mismo archivo — ya no se quita `</div>` en distintivos al quitar autor | Evita degradación progresiva del HTML en cada visita | validado |
| Tarjetas distintivos sin autor | `remove_distintivos_author_blocks()` + IDs avatar/autor | Sin barra gris «Rodrigo Ávila» en `/distintivos/` y artículos relacionados | validado |
| Tarjetas `/articulos/` estilo distintivos | `data-ibvp-archive-list="articulos"`, CSS B/N, `strip_author` | Listado coherente con distintivos; paginación 1–4 | validado |
| Paginación bajo el listado | `normalize_posts_pagination()` + CSS `ibvp-brizy-ui.css` v1.5.3 | Números de página centrados tras último ítem | validado |
| Quitado degradado `::after` en imágenes | `ibvp-brizy-ui.css` | Sin cajas negras en miniaturas ni secciones footer mal anidadas | validado |
| Miniaturas YouTube sermones | `ibvp-youtube-sermons.php` v1.1.1 — `youtube_thumbnail_available()` | Videos sin `maxresdefault` usan `hqdefault` (ej. Kerrville, Jonás) | validado |
| Formularios CONTACTAR | `configure-ibvp-contact-forms.php` vía `install-ibvp-mu-plugins.ps1` | 4 formularios → `tapia.arancibia05@gmail.com` en lab | validado |
| Auditoría lab | `docs/AUDITORIA_LAB_IBVP.md` | 23 páginas HTTP 200; inventario de pendientes contenido/PDF | aplicado |

### Problema crítico resuelto — `/distintivos/` desorganizado

**Síntomas:** un solo artículo con texto muy estrecho; paginación ausente o mal ubicada; rectángulos negros con degradado en Reuniones, Ubicación y Contáctenos.

**Causa raíz:** `repair_posts_row_after_author_strip()` eliminaba un `</div>` en **cada request** al procesar listados de distintivos. La columna de contenido (`vn66C67TnOam`) quedaba anidada dentro de la columna imagen (`tjob3zHqOh8_`), comprimiendo el texto. El HTML mal cerrado arrastraba el footer dentro del widget de posts; el CSS `::after` con degradado se aplicaba a imágenes fuera de contexto.

**Solución:**

1. Reemplazar la reparación por `normalize_posts_row_column_closes()`: exactamente **4** cierres `</div>` tras `</picture>` y antes de la columna de contenido.
2. Añadir `content_column_id` en configs (`vn66C67TnOam` distintivos, `m9E8Jrc9mck0` artículos).
3. Subir `DISTINTIVOS_POSTS_VERSION` y `ARCHIVE_POSTS_VERSION` a **8**.
4. Eliminar regla `::after` de autor en listados.

**Verificación DOM (lab):** 5 ítems; columnas imagen 259px + contenido 821px; `contentInRow: true`; paginación 1–3; sin degradado en `::after`.

### Archivos principales modificados

```
deploy/wordpress/mu-plugins/ibvp-brizy-downloads.php   # v1.5.10
deploy/wordpress/mu-plugins/ibvp-youtube-sermons.php   # v1.1.1 (nuevo)
deploy/wordpress/mu-plugins/ibvp-site-header.php         # v1.2.0
deploy/wordpress/mu-plugins/ibvp-latest-articles.php   # v1.1.2 (nuevo)
deploy/wordpress/mu-plugins/ibvp-contact-forms.php     # v1.2.1 (nuevo)
deploy/wordpress/mu-plugins/ibvp-smtp-mail.php         # v1.0.0 (nuevo)
deploy/wordpress/mu-plugins/ibvp-site-header/ibvp-brizy-ui.css  # v1.5.3
deploy/aws/install-ibvp-mu-plugins.ps1
docs/AUDITORIA_LAB_IBVP.md
```

### Respaldo v1.4

| Recurso | Ubicación |
|---------|-----------|
| BD lab | `backups/lab-gerar_wp-2026-06-03.sql` (local, gitignored) |
| Notas de sesión | `backups/SESSION_2026-06-03_v1.4.md` |
| Git | tag `v1.4` en `origin/main` |

```powershell
powershell -File deploy/aws/install-ibvp-mu-plugins.ps1 -LabIp "98.93.93.128"
```

### Preparación producción → **desplegado 2026-06-20**

| Recurso | Ubicación |
|---------|-----------|
| Guía completa | `docs/DESPLIEGUE_PRODUCCION.md` |
| Paquete ZIP | `deploy/production/release-v1.4.zip` |
| Deploy web (sin SSH) | `deploy/production/run-web-deploy.py` |
| Registry parcheado | `deploy/production/Registry.php.patched` |

**Producción:** https://iglesiabiblicadevalparaiso.org/ — mu-plugins v1.4 + parche Brizy aplicados. Scripts temporales eliminados del servidor.

---

## Sesión 2026-06-20 — Despliegue producción v1.4 (HostGator)

### Resumen

Despliegue a `iglesiabiblicadevalparaiso.org`: subida FTP de 6 mu-plugins + assets, parche `Registry.php` (formato HostGator distinto al lab), parche Brizy Pro, formularios CONTACTAR, shortcodes, symlinks PDF. HostGator **sin SSH** → orquestador web one-shot (`ibvp-web-orchestrator.php`, autolimpieza).

| Paso | Resultado |
|------|-----------|
| FTP mu-plugins | 6 PHP + `ibvp-site-header/` |
| Registry.php | Subido pre-parcheado (patch automático falló por formato) |
| Parche Brizy | Pro main/loop ya parcheados; recompilación páginas 4068, 2105, 5711 |
| `/distintivos/` (5673) | Sin `savePost()` — correcciones runtime mu-plugins |
| Verificación HTTP | `/`, `/quienes-somos/`, `/distintivos/`, `/articulos/`, `/sermones/` → **200** |
| Scripts temporales | Eliminados del servidor |

### Preparación producción (histórico v1.4)
| FTP (simulación) | `python deploy/production/upload-via-ftp.py` |

`patch-brizy-ibvp.php` actualizado: **no** recompila página 5673 con `savePost()`; incluye página 5711 (artículos).

**Informe antes/después:** `docs/INFORME_ANTES_DESPUES_IBVP.md`

---

## Sesión 2026-06-17 / 2026-06-18 — Release v1.3 (lab AWS)

### Resumen

Restauración completa de `/distintivos/`, cabecera nativa contextual, artículos PDF, eliminación de contenido demo y textos reales en hero y sección de contacto. Corrección crítica de meta Brizy y de filtros mu-plugin que truncaban el HTML.

| Cambio | Evidencia | Impacto | Estado |
|--------|-----------|---------|--------|
| Mu-plugin cabecera IBVP | `deploy/wordpress/mu-plugins/ibvp-site-header.php` v1.1.3 | Logo, menú contextual (Home, Atrás, secciones por página) en páginas Brizy | validado |
| Mu-plugin PDF + textos distintivos | `ibvp-brizy-downloads.php` v1.2.5 | URLs PDF, shortcodes `[su_button]`, subtítulo y contacto en español | validado |
| CSS UI Brizy | `ibvp-site-header/ibvp-brizy-ui.css` v1.2.3 | Subtítulo hero centrado (`page-id-5673`, bloque `pvpDMOTyADfP`) | validado |
| Brizy Pro + uploads en lab | `fix-lab-plugins.sh`, sync FTP | Páginas Brizy con estilos; ya no pantalla en blanco | validado |
| Restauración meta página 5673 | `full-restore-distintivos.php` | `brizy` como array PHP (no string serializado); compiled sections intactos | validado |
| Fix versiones sin `savePost()` | `fix-distintivos-versions.php` | Evita corrupcir meta `brizy` (~276 bytes) en cada visita | validado |
| Symlinks PDF por slug | `fix-pdf-symlinks.sh` | `como-evangelizar-a-los-hijos.pdf` → archivo con nombre corrupto en uploads | validado |
| Shortcodes Ultimate activo | `activate-shortcodes.php` | Botones «Descargar PDF» renderizan en artículos | validado |
| Posts Lorem Ipsum a papelera | `trash-dummy-posts.php` | IDs 3076, 3078, 3331, 4062, 4064, 4066 (sin borrar imágenes) | validado |
| IP lab actualizada | `deploy/aws/README.md` | EC2 `3.238.205.51`; notas tras reinicio | aplicado |
| Script URLs tras reinicio EC2 | `fix-lab-site-url.sh` | `siteurl` / `home` al cambiar IP pública | aplicado |

### Página `/distintivos/` (ID 5673)

**Problemas encontrados y soluciones:**

1. **Solo hero + formulario visible**  
   - Causa: regex amplio en `fix_distintivos_hero` borraba ~50 KB de HTML (grilla, contacto, footer).  
   - Solución: reemplazo acotado al bloque `data-brz-custom-id="pvpDMOTyADfP"`.

2. **Meta Brizy corrupta**  
   - Causa: `update_post_meta('brizy', $string_serializado)`; Brizy espera array con clave `brizy-post`.  
   - Causa adicional: `fix-distintivos-versions.php` llamaba `savePost()` y dejaba meta en ~5 bytes.  
   - Solución: `unserialize()` del backup y `update_post_meta('brizy', $storage)`; versiones vía meta keys `brizy-post-compiler-version` sin `savePost()`.

3. **Subtítulo Lorem Ipsum**  
   - Texto aplicado vía filtro (bloque `pvpDMOTyADfP`): convicciones bíblicas + invitación a conocer cada tema.

4. **Sección Contáctenos con Lorem**  
   - Texto equilibrado aplicado en bloque `jzwy97A9Fwkc` (v1.2.5).

**Estado verificado en lab:** 5 secciones, grilla de artículos (categoría `distintivo`, 12 posts), paginación, pie con reuniones/ubicación, sin Lorem en hero/contacto.

### Menú contextual (cabecera)

| Contexto | Enlaces |
|----------|---------|
| Home | ¿Quienes Somos? · En Que Creemos (`/distintivos/`) |
| `/quienes-somos/` | Home · En Que Creemos |
| `/distintivos/` | Home · ¿Quienes Somos? |
| Artículos distintivos | Atrás · Home |

### Formulario CONTACTAR (`bMqnwaRe8URe`)

| Aspecto | Detalle |
|---------|---------|
| Envío técnico | `POST` → `wp-admin/admin-ajax.php?action=brizy_submit_form` |
| Mecanismo previsto | Integración Brizy «WordPress» → `wp_mail()` al `emailTo` configurado |
| **Estado en lab** | Proyecto Brizy activo sin formularios en meta (`forms: 0`); **no envía correo** hasta configurar integración |
| Formularios antiguos (otras páginas) | `jpsepulvedaf@gmail.com` |
| Correo institucional (footer) | `iglesiabiblicavalpo@gmail.com` |
| `admin_email` WordPress (lab) | `rodrigoavilaleal@gmail.com` |

Ver pendiente #9 en `PENDIENTES.md`.

### Archivos de despliegue

```powershell
# Mu-plugins + PDFs + shortcodes
powershell -File deploy/aws/install-ibvp-mu-plugins.ps1

# Restaurar distintivos si meta se corrompe
sudo -u www-data php /tmp/full-restore-distintivos.php
sudo -u www-data php /tmp/fix-distintivos-versions.php
```

Backups en servidor: `/tmp/restore-brizy-5673.ser`, `/tmp/restore-compiled-5673.ser`.

### Regla operativa Brizy (distintivos)

- Meta `brizy` sana: array con `brizy-post.editor_data` ~101 KB.  
- Corrupto: ~276 bytes o string serializado.  
- **No usar** `compile_page()` en 5673 — destruye contenido.  
- Tras visitas HTTP, verificar longitud meta; restaurar desde `.ser` si hace falta.

---

## Sesión 2026-06-17 — Release v1.2

| Cambio | Estado |
|--------|--------|
| Lab Brizy operativo, guía producción `docs/FIX_BRIZY_PRODUCCION.md` | validado |
| Dump BD lab, tag `v1.2` | validado |

---

## Sesión 2026-06-15 / 2026-06-16 — Inicio proyecto

| Cambio | Estado |
|--------|--------|
| Carpeta Gerar, acceso cPanel, diagnóstico Brizy/Brizy Pro | validado |
| Backup FTP + repo GitHub `Gerar-IBVP` | validado |
| Auditoría sitio `docs/AUDITORIA_SITIO_IBVP.md` | aplicado |

---

## Historial de versiones Git

| Tag | Fecha | Notas |
|-----|-------|-------|
| v1.4 | 2026-06-03 | Listados distintivos/artículos/sermones OK, layout HTML normalizado, respaldo BD lab |
| v1.3 | 2026-06-18 | Mu-plugins IBVP, `/distintivos/` restaurado, textos ES, PDFs, formulario documentado |
| v1.2 | 2026-06-17 | Lab Brizy OK, parches, guía producción |
| (inicial) | 2026-06-16 | Mockup, auditoría, script backup FTP |
