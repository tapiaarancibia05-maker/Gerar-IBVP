# Bitácora — Proyecto Gerar (IBVP)

> **Sitio:** Iglesia Bíblica de Valparaíso  
> **Lab AWS:** http://3.238.205.51/  
> **Repo:** https://github.com/critapiaa-beep/Gerar-IBVP  
> **Relacionado:** `PENDIENTES.md`, `docs/FIX_BRIZY_PRODUCCION.md`

---

## Objetivo de esta bitácora

Registrar cambios técnicos, decisiones y validaciones del laboratorio WordPress/Brizy para restaurar y mejorar el sitio IBVP sin perder trazabilidad.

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
| v1.3 | 2026-06-18 | Mu-plugins IBVP, `/distintivos/` restaurado, textos ES, PDFs, formulario documentado |
| v1.2 | 2026-06-17 | Lab Brizy OK, parches, guía producción |
| (inicial) | 2026-06-16 | Mockup, auditoría, script backup FTP |
