# Respaldos — Gerar / IBVP

## Backup cierre v1.4 (2026-06-03)

| Campo | Valor |
|-------|--------|
| BD lab AWS | `backups/lab-gerar_wp-2026-06-03.sql` (~74 MB, gitignored) |
| Código | Git tag `v1.4` → `origin/main` |
| Notas | `backups/SESSION_2026-06-03_v1.4.md` |

## Backup pre-reparación (2026-06-17)

| Campo | Valor |
|-------|--------|
| Origen | `public_html` @ `iglesiabiblicadevalparaiso.org` |
| Carpeta local | `backups/2026-06-16-wordpress/` *(gitignored)* |
| Motivo | Rollback antes de actualizar/desactivar Brizy Pro |
| Diagnóstico | Fatal error `brizy-pro/main.php:438` — Brizy 2.7.24 vs Pro 2.4.36 |

## Cómo descargar de nuevo

```powershell
cd "C:\Users\tapia\Documentos\Gerar"
# Copiar credentials.local.json.example → credentials.local.json (no commitear)
python scripts/backup-wordpress-ftp.py
```

## Rollback en HostGator

1. cPanel → **Administrador de archivos** → `public_html`
2. Renombrar `public_html` actual → `public_html_roto`
3. Subir contenido de `backups/2026-06-16-wordpress/` a `public_html`
4. Verificar permisos carpetas `755`, archivos `644`

## Base de datos

Este backup es **solo archivos**. Para restore completo exportar también MySQL desde cPanel → **phpMyAdmin** → BD `iglesi22_prod_ibvalparaiso`.

## GitHub

El repositorio incluye mockup, docs y scripts. **No** incluye el mirror WordPress ni credenciales.
