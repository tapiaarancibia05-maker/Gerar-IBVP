# Producción — paquete v1.4 (sin desplegar)

Archivos listos para subir a **HostGator** cuando decidas desplegar.

## Generar / actualizar paquete

```powershell
cd "C:\Users\tapia\Documentos\Gerar"
powershell -ExecutionPolicy Bypass -File deploy/production/package-v1.4.ps1
```

Salida:

- `release-v1.4/` — carpeta con todo el contenido
- `release-v1.4.zip` — mismo contenido comprimido

## Guías

| Documento | Contenido |
|-----------|-----------|
| [docs/DESPLIEGUE_PRODUCCION.md](../../docs/DESPLIEGUE_PRODUCCION.md) | Guía completa paso a paso |
| [CHECKLIST.md](CHECKLIST.md) | Lista de verificación imprimible |
| [docs/FIX_BRIZY_PRODUCCION.md](../../docs/FIX_BRIZY_PRODUCCION.md) | Detalle parche Brizy |

## Simular subida FTP (no sube)

```powershell
python deploy/production/upload-via-ftp.py
```

## Despliegue real (cuando estés listo)

1. Backup FTP + MySQL
2. `python deploy/production/upload-via-ftp.py --execute`
3. Terminal cPanel: `bash run-production-deploy.sh`

**No ejecutar hasta tener backup del día.**
