# Changelog — Gerar IBVP

## [1.4] — 2026-06-03

### Añadido
- Normalización HTML de filas Brizy en listados (`normalize_posts_row_column_closes`).
- Mu-plugins: `ibvp-youtube-sermons`, `ibvp-latest-articles`, `ibvp-contact-forms`, `ibvp-smtp-mail`.
- Auditoría lab: `docs/AUDITORIA_LAB_IBVP.md`.
- Respaldo BD lab: `backups/lab-gerar_wp-2026-06-03.sql` (local).
- Notas de cierre: `backups/SESSION_2026-06-03_v1.4.md`.

### Corregido
- `/distintivos/`: grilla de artículos, paginación, secciones Reuniones/Ubicación/Contáctenos sin artefactos negros.
- `/articulos/`: tarjetas estilo distintivos, sin autor Rodrigo, paginación.
- `/sermones/`: miniaturas YouTube con fallback `hqdefault`.
- CSS listados: imágenes B/N, paginación centrada; eliminado degradado `::after` de autor.

### Versiones mu-plugins
- `ibvp-brizy-downloads` 1.5.10, `ibvp-brizy-ui.css` 1.5.3, `ibvp-youtube-sermons` 1.1.1.

## [1.3] — 2026-06-18

### Añadido
- Mu-plugins cabecera, PDFs, textos distintivos, restauración meta Brizy página 5673.

## [1.2] — 2026-06-17

### Añadido
- Lab WordPress en AWS EC2 (`98.81.14.242`) con Brizy + BD sincronizada desde producción.
- Parche compatibilidad Brizy 2.7.24 / Brizy Pro 2.4.36 (lab validado en `/quienes-somos/`).
- Scripts: sync BD/assets, deploy lab, parche producción (`deploy/production/patch-brizy-ibvp.php`).
- Documentación: `docs/FIX_BRIZY_PRODUCCION.md`, `deploy/aws/BRIZY_LAB.md`.

### Pendiente para siguiente sesión
- Aplicar parche Brizy en HostGator (producción).
- Actualizar Brizy Pro desde licencia.
- Recrear menú «Recursos» en navegación WP.

### Infraestructura
- Instancia EC2 `i-0bc088849c36284cf` apagada al cierre de sesión (v1.2) para ahorro de costos.

## [1.0] — 2026-06-16

- Mockup estático, auditoría del sitio, backup FTP inicial, repo GitHub.
