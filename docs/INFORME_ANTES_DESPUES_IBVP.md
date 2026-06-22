# Informe — Antes y después de los arreglos IBVP

**Proyecto:** Gerar — Iglesia Bíblica de Valparaíso  
**Elaborado:** 2026-06-03  
**Referencias:** `AUDITORIA_SITIO_IBVP.md` (antes), `AUDITORIA_LAB_IBVP.md` + validaciones v1.4 (después)  
**Entorno validado:** Lab AWS http://98.93.93.128/ (tag Git `v1.4`; IP en `deploy/aws/LAB_IP`)  
**Producción:** https://iglesiabiblicadevalparaiso.org/ — **aún sin desplegar** los arreglos v1.4

---

## 1. Resumen ejecutivo

El sitio en **producción (junio 2026)** estaba **parcialmente inutilizable**: solo la página de inicio respondía correctamente; el resto de rutas principales devolvía error 500 o 404. Tras varias sesiones de trabajo en un **laboratorio aislado** (WordPress + Brizy + mu-plugins IBVP), el sitio quedó **navegable, estable y coherente** en 23 páginas auditadas, con correcciones visibles en distintivos, artículos, sermones y quiénes somos.

| Indicador | Antes (producción) | Después (lab v1.4) |
|-----------|-------------------|---------------------|
| Páginas internas HTTP 200 | 1 de 5 rutas clave | **23 de 23** auditadas |
| Error 500 en Brizy | Sí (quienes-somos, distintivos, sermones, artículos) | **No** |
| Menú y cabecera | 2 enlaces rotos / limitados | Cabecera IBVP contextual + menú Recursos |
| `/distintivos/` | Caída o solo hero + formulario | Grilla 5 tarjetas, paginación, textos en español |
| `/articulos/` | Caída | Listado unificado, paginación 1–4, sin barra de autor |
| `/sermones/` | Caída | Grid YouTube con miniaturas corregidas |
| `/quienes-somos/` | Caída / tags `{{brizy_dc_*}}` | Biografía completa, sin Lorem |
| PDFs distintivos | Enlaces rotos por nombres corruptos | Symlinks + botones `[su_button]` operativos |
| Formulario contacto | Sin integración documentada | 4 formularios configurados (SMTP pendiente en prod) |
| Despliegue a producción | — | Paquete listo, **no aplicado aún** |

---

## 2. Comparación por página

### 2.1 Página de inicio (`/`)

| Aspecto | Antes | Después |
|---------|-------|---------|
| Carga | HTTP 200 | HTTP 200 |
| Contenido | Misión, horarios, mapa, sermones recientes | Igual + cabecera mu-plugin en páginas Brizy hijas |
| Meta SEO | «Otro sitio de WordPress» (Yoast) | Pendiente corrección ortográfica/meta |
| Ortografía hero | «IGLESIA BIBLICA VALPARAISO» | Filtro parcial; mejora pendiente en home |

### 2.2 ¿Quiénes somos? (`/quienes-somos/`)

| Aspecto | Antes | Después |
|---------|-------|---------|
| HTTP | **500** | **200** |
| Contenido visible | Error fatal / pantalla en blanco | Biografía del pastor, sección Reuniones |
| Brizy dinámico | Tags crudos `{{brizy_dc_post_loop}}` si Pro fallaba | Loops y tarjetas renderizan correctamente |
| Lorem ipsum | Presente en bloques editor | **Eliminado** (filtros mu-plugin) |
| Párrafo duplicado (Minnesota) | Sí | **Corregido** |

**Arreglos clave:** parche compatibilidad Brizy 2.7.24 / Pro 2.4.36; filtros `fix_quienes_somos_hero`, `fix_quienes_somos_bio_duplicate`.

### 2.3 Distintivos (`/distintivos/`)

| Aspecto | Antes | Después |
|---------|-------|---------|
| HTTP | **500** | **200** |
| Vista al usuario | Error o solo título + formulario (sin grilla) | Hero con subtítulo en español + **12 distintivos** en grilla |
| Tarjetas | N/A o rotas | Imagen B/N, título morado, fecha, extracto |
| Autor en tarjetas | Barra gris «Rodrigo Ávila» | **Eliminada** |
| Paginación | Ausente o mal ubicada | **1, 2, 3** centrada bajo el listado |
| Secciones Reuniones / Ubicación / Contáctenos | Cajas negras con degradado (layout roto) | **Restauradas** — layout horizontal correcto |
| Contenido demo | Lorem en hero y contacto | Textos reales en español |
| Meta Brizy (ID 5673) | Corrupta (~276 bytes) tras `savePost()` | Restaurada desde backup; **no** se recompila con `savePost()` |

**Arreglos clave (v1.3 + v1.4):** restauración meta Brizy; `normalize_posts_row_column_closes()`; eliminación de `::after` con degradado; `normalize_posts_pagination()`.

### 2.4 Artículos (`/articulos/`)

| Aspecto | Antes | Después |
|---------|-------|---------|
| HTTP | **500** | **200** |
| Listado | No disponible | Tarjetas alineadas con estilo distintivos |
| Autor | «Rodrigo Ávila» en barra gris | **Eliminado** |
| Imágenes | `no-image.png` / placeholder | Fallback a imágenes reales o alternativas del sitio |
| Paginación | N/A | **1–4** visible y centrada |
| Filtro categorías | N/A | Solo distintivo, declaración doctrinal y artículo |

**Arreglos clave:** `ARCHIVE_LIST_CONFIGS` artículos; `strip_author`; CSS `data-ibvp-archive-list="articulos"`.

### 2.5 Sermones (`/sermones/`)

| Aspecto | Antes | Después |
|---------|-------|---------|
| HTTP | **500** | **200** |
| Listado | No disponible | Grid de videos YouTube del canal IBVP |
| Miniaturas | Gris / `no-image` en videos antiguos | Fallback `hqdefault.jpg` cuando `maxresdefault` no existe |
| Hero Lorem | «Sed ut perspiciatis…» (en auditoría intermedia) | Parcialmente corregido; hero aún mejorable |
| Autor en tarjetas | Rodrigo Ávila (esperado en sermones) | Se mantiene donde corresponde |

**Arreglos clave:** `ibvp-youtube-sermons.php` v1.1.1; verificación `content-length` de miniaturas YouTube.

### 2.6 Artículos individuales (distintivos / doctrina)

| Aspecto | Antes | Después |
|---------|-------|---------|
| HTTP | Variable (500 en sitio roto) | **200** en 12 posts auditados |
| Botón «Descargar PDF» | Enlace roto (nombre archivo ≠ slug URL) | **Operativo** vía symlinks + Shortcodes Ultimate |
| Texto artículo | A veces con shortcodes sin renderizar | `[su_button]` renderiza botón azul PDF |

**Arreglos clave:** `fix_content()` URLs PDF; `fix-pdf-symlinks.sh`; activación Shortcodes Ultimate.

### 2.7 Declaraciones doctrinales (5 páginas)

| Aspecto | Antes | Después |
|---------|-------|---------|
| HTML página | 500 en prod / 200 en lab | **200** |
| PDF descarga | Enlace con tildes vs archivo mojibake en disco | **Sigue roto** — pendiente renombrar 5 PDFs o symlinks |

---

## 3. Problemas críticos — de dónde venían y cómo se resolvieron

### 3.1 Error 500 en todas las páginas Brizy

**Antes:** Brizy 2.7.24 cambió APIs internas; Brizy Pro 2.4.36 llamaba `new Brizy_Content_PlaceholderProvider($context)` y fallaba con fatal error.

**Después:** Parche en `main.php`, `post-loop.php` y `Registry.php` → `::getInstance($context)` + soporte wildcard. Plugins activos; páginas compilan y sirven HTML.

### 3.2 `/distintivos/` truncado (solo hero)

**Antes:** Filtro `fix_distintivos_hero` con regex demasiado amplio eliminaba ~50 KB de HTML (grilla, contacto, pie).

**Después:** Reemplazo acotado al bloque `pvpDMOTyADfP`; secciones completas visibles.

### 3.3 Lista de artículos desorganizada (regresión v1.4)

**Antes (en lab, tras intento de unificar tarjetas):** Una sola tarjeta estrecha; texto con 2–3 palabras por línea; paginación oculta; rectángulos negros en Reuniones/Ubicación/Contáctenos.

**Después:** Función errónea quitaba un `</div>` en cada visita; columna de texto quedaba dentro de la columna imagen. Solución: `normalize_posts_row_column_closes()` — exactamente 4 cierres HTML entre imagen y texto; verificado 259px + 821px por fila.

### 3.4 Meta Brizy corrupta (página 5673)

**Antes:** Meta `brizy` reducida a ~276 bytes tras `savePost()` o serialización incorrecta → página casi vacía.

**Después:** Restauración desde `.ser`; versiones vía meta keys sin `savePost()`; regla operativa documentada en bitácora.

---

## 4. Componentes técnicos implementados

### 4.1 Mu-plugins (capa de corrección sin tocar editor Brizy)

| Plugin | Versión | Función principal |
|--------|---------|-------------------|
| `ibvp-site-header.php` | 1.2.0 | Logo, menú contextual, navegación Recursos |
| `ibvp-brizy-downloads.php` | 1.5.10 | PDFs, listados, paginación, layout HTML, textos ES |
| `ibvp-youtube-sermons.php` | 1.1.1 | Grid YouTube en `/sermones/` |
| `ibvp-latest-articles.php` | 1.1.2 | Tarjetas artículos en home y posts relacionados |
| `ibvp-contact-forms.php` | 1.2.1 | Mejoras formulario Brizy |
| `ibvp-smtp-mail.php` | 1.0.0 | Envío SMTP (requiere secrets en servidor) |
| `ibvp-brizy-ui.css` | 1.5.3 | Estilos tarjetas, paginación, imágenes B/N |

### 4.2 Infraestructura y respaldos

| Recurso | Detalle |
|---------|---------|
| Lab EC2 | `i-0bc088849c36284cf` — http://98.93.93.128/ |
| Backup BD lab | `backups/lab-gerar_wp-2026-06-03.sql` (~72 MB, local) |
| Git | Tag `v1.4`, commit producción prep `7dc3460` |
| Paquete producción | `deploy/production/release-v1.4.zip` (listo, no subido) |

### 4.3 Releases acumulados

| Versión | Fecha | Logro principal |
|---------|-------|-----------------|
| v1.2 | 2026-06-17 | Lab Brizy operativo; parche error 500 |
| v1.3 | 2026-06-18 | `/distintivos/` restaurado; cabecera; PDFs; textos ES |
| v1.4 | 2026-06-03 | Listados distintivos/artículos/sermones; layout HTML; respaldo |

---

## 5. Experiencia del visitante — resumen visual

```
ANTES (producción)                    DESPUÉS (lab v1.4)
─────────────────────                 ─────────────────────
Home          ✅ OK                   Home          ✅ OK
Quiénes somos ❌ Error 500            Quiénes somos ✅ Biografía + reuniones
Distintivos   ❌ Error 500            Distintivos   ✅ Grilla + paginación + contacto
Sermones      ❌ Error 500            Sermones      ✅ Videos YouTube
Artículos     ❌ Error 500            Artículos     ✅ Listado + paginación
Menú          ❌ Enlaces rotos         Menú          ✅ Header IBVP + Recursos
PDF distintivo ❌ Enlace roto         PDF distintivo ✅ Descarga OK
PDF declaración ❌ Nombre archivo     PDF declaración ⏳ Pendiente (5 archivos)
Formulario    ❓ Sin integración      Formulario    ⚠️ Configurado; SMTP opcional
```

---

## 6. Lo que aún no está resuelto

| Prioridad | Pendiente | Dónde aplica |
|-----------|-----------|--------------|
| Alta | Desplegar v1.4 a **producción** HostGator | `docs/DESPLIEGUE_PRODUCCION.md` |
| Alta | 5 PDFs declaraciones (nombres mojibake) | Páginas declaración doctrinal |
| Alta | SMTP / recepción correo formulario | Contáctenos |
| Media | Lorem / `no-image` residual en hero sermones-artículos | `/sermones/`, `/articulos/` |
| Media | Ortografía menú y meta Yoast | Global |
| Media | Actualizar Brizy Pro desde licencia | Fix definitivo vs parche |
| Baja | Copyright 2026 en footer | Global |

---

## 7. Conclusión

Los arreglos transformaron un sitio con **navegación principal rota** y **páginas internas inaccesibles** en un entorno de laboratorio **estable y usable**, con contenido doctrinal, listados de recursos y formulario de contacto coherentes con la identidad de la iglesia. La mayor parte del trabajo se logró **sin reescribir el sitio desde cero**, mediante parches de compatibilidad Brizy y mu-plugins que corrigen HTML, enlaces y estilos en tiempo de ejecución.

**Producción pública** (`iglesiabiblicadevalparaiso.org`) **sigue en el estado «antes»** hasta ejecutar el despliegue preparado en `deploy/production/`. Se recomienda: backup del día → subida del paquete v1.4 → `run-production-deploy.sh` → checklist en `deploy/production/CHECKLIST.md`.

---

## 8. Referencias

- Auditoría inicial: [`docs/AUDITORIA_SITIO_IBVP.md`](AUDITORIA_SITIO_IBVP.md)
- Auditoría lab: [`docs/AUDITORIA_LAB_IBVP.md`](AUDITORIA_LAB_IBVP.md)
- Bitácora técnica: [`BITACORA.md`](../BITACORA.md)
- Guía despliegue: [`docs/DESPLIEGUE_PRODUCCION.md`](DESPLIEGUE_PRODUCCION.md)
- Repositorio: https://github.com/critapiaa-beep/Gerar-IBVP (tags `v1.4`, `v1.3`, `v1.2`)
