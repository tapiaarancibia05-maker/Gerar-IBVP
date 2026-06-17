# Gerar — Iglesia Bíblica de Valparaíso (IBVP)

Proyecto de mejora web para [iglesiabiblicadevalparaiso.org](https://iglesiabiblicadevalparaiso.org/).

## Repositorio

| | |
|---|---|
| **GitHub** | https://github.com/critapiaa-beep/Gerar-IBVP |
| **Carpeta local** | `C:\Users\tapia\Documentos\Gerar` |
| **Rama** | `main` |

## Estructura

```text
Gerar/
├── backups/              # Mirror WordPress (gitignored) + README rollback
├── docs/                 # Auditoría, diagnóstico error 500
├── scripts/              # backup-wordpress-ftp.py
├── src/mockup/           # Mockup HTML/CSS (demo local)
├── assets/
├── credentials.local.json.example   # Plantilla FTP (no commitear .local)
└── PROYECTO.md / PENDIENTES.md
```

## Mockup local

```powershell
cd src\mockup
python -m http.server 5500
# → http://localhost:5500
```

## Backup del sitio en producción (rollback)

1. Copiar `credentials.local.json.example` → `credentials.local.json` (datos cPanel/FTP).
2. Ejecutar:

```powershell
cd "C:\Users\tapia\Documentos\Gerar"
python scripts/backup-wordpress-ftp.py
```

3. Resultado en `backups/AAAA-MM-DD-wordpress/` + `BACKUP_MANIFEST.json`.
4. **También exportar la BD** en cPanel → phpMyAdmin → `iglesi22_prod_ibvalparaiso`.

Ver `backups/README.md` para restaurar.

## Diagnóstico actual

Error 500 en páginas internas: **Brizy 2.7.24** incompatible con **Brizy Pro 2.4.36**.  
Detalle: `docs/DIAGNOSTICO_ERROR_500.md`

## Abrir en Cursor

`Gerar.code-workspace` o **Archivo → Abrir carpeta** → esta ruta.
