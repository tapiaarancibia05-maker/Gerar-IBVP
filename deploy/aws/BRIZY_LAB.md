# Estado lab Brizy (2026-06-17)

## Problema raiz
- **Brizy free 2.7.24** + **Brizy Pro 2.4.36** son incompatibles (Pro desactualizado).
- Sin Pro activo: secciones «Últimos Sermones/Artículos» muestran tags crudos `{{brizy_dc_*}}`.
- Con Pro activo sin parche: HTTP 500 (`PlaceholderProvider::__construct()` privado, luego `registerPlaceholderName(null)`).

## Parche aplicado en lab (2026-06-17)
1. `brizy-pro/main.php` y `post-loop.php`: `new Brizy_Content_PlaceholderProvider($ctx)` → `::getInstance($ctx)`
2. `brizy/.../Registry.php`: omitir placeholders sin nombre (p. ej. `NavItem`) y restaurar búsqueda por `support()` para wildcards.

Script: `deploy/aws/fix-brizy-pro-compat.sh` (+ `patch-brizy-registry.php` o copiar `Registry.php` parcheado).

## Verificación
http://98.81.14.242/quienes-somos/ → HTTP 200, loops de posts renderizados, sin `brizy_dc_post_loop` visible.

## Fix definitivo (producción)
Actualizar **Brizy Pro** a versión alineada con Brizy 2.7.x desde la cuenta Brizy, luego aplicar mismos parches o revalidar sin ellos.

Scripts: `scripts/sync-wp-assets-to-lab.py`, `deploy/aws/brizy-regen.php`
