# Changelog — Gerar IBVP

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
