# Diagnóstico técnico — Error 500 IBVP (2026-06-16)

## Síntoma

- Home (`/`) → HTTP 200
- Páginas internas (`/quienes-somos/`, `/distintivos/`, `/sermones/`, etc.) → HTTP 500
- Mensaje WP: «Hubo un error crítico en tu sitio web»

## Causa raíz

```
PHP Fatal error: Call to private Brizy_Content_PlaceholderProvider::__construct()
from scope BrizyPro_Main in wp-content/plugins/brizy-pro/main.php:438
```

**Incompatibilidad de versiones** entre plugins Brizy:

| Plugin | Versión instalada |
|--------|-------------------|
| Brizy | 2.7.24 |
| Brizy Pro | 2.4.36 |

Las páginas construidas con Brizy entran en modo `compile`/`preview` y el Pro falla al instanciar una clase que en Brizy free pasó a constructor privado.

## Entorno

| Dato | Valor |
|------|--------|
| Hosting | HostGator Chile |
| Ruta | `/home4/iglesi22/public_html/` |
| WordPress | 6.9.4 |
| Tema | Nivaro (+ Blocksy instalado) |
| Log | `public_html/error_log` |

## Reparación propuesta (orden)

1. **Backup completo** (archivos + BD) — ver `backups/README.md`
2. **Parche validado en lab AWS** — guía paso a paso: `docs/FIX_BRIZY_PRODUCCION.md`  
   Script: `deploy/production/patch-brizy-ibvp.php`
3. Actualizar **Brizy Pro** a versión compatible con Brizy 2.7.x (cuando tengas el ZIP de licencia)
4. Si falla: renombrar `wp-content/plugins/brizy-pro` → `brizy-pro.disabled` (solo emergencia)
5. Corregir menú «En qué creemos» → slug real (`/distintivos/` u otra página)
6. Eliminar `readme.html` público

## Rollback

Restaurar carpeta `backups/2026-06-16-wordpress/` a `public_html` vía FTP/cPanel.
