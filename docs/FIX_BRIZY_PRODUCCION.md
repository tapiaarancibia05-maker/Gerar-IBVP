# Reparar Brizy en producción (HostGator)

Guía para corregir el error 500 y las etiquetas `{{brizy_dc_*}}` visibles en páginas como **Quiénes Somos**, probada primero en el lab AWS.

## Resumen del problema

| Componente | Versión actual | Rol |
|------------|----------------|-----|
| Brizy (free) | 2.7.24 | Constructor de páginas |
| Brizy Pro | 2.4.36 | Contenido dinámico (loops de sermones/artículos) |

Brizy 2.7 cambió APIs internas; Pro 2.4.36 no las usa bien → **HTTP 500** o, si Pro está desactivado, **tags crudos** en pantalla.

## Antes de tocar producción

1. **Backup completo** (archivos + base de datos) — ver `backups/README.md`
2. **Ventana de mantenimiento** corta (5–15 min) si es posible
3. Confirmar que el lab sigue OK: http://3.236.144.229/quienes-somos/
4. Paquete v1.4 preparado: `docs/DESPLIEGUE_PRODUCCION.md` y `deploy/production/release-v1.4.zip`

## Estrategia recomendada (dos fases)

### Fase A — Parche rápido (sin esperar ZIP nuevo)

Aplica el mismo workaround del lab. Restaura el sitio con Brizy Pro activo.

### Fase B — Actualización definitiva (cuando tengas el ZIP)

1. Entra en [brizy.io](https://www.brizy.io) → cuenta de licencia → descarga **Brizy Pro** más reciente compatible con 2.7.x
2. En wp-admin: **Plugins → Añadir nuevo → Subir plugin** (o sustituir carpeta vía FTP)
3. Tras actualizar Pro, **revisa si el parche sigue siendo necesario** (puede que la versión nueva ya lo incluya)
4. Recompila páginas Brizy (paso 5 abajo)

---

## Fase A — Pasos en HostGator

### Datos del servidor

| Dato | Valor |
|------|--------|
| Dominio | `iglesiabiblicadevalparaiso.org` |
| Ruta WordPress | `/home4/iglesi22/public_html/` |
| Prefijo tablas | `ibv_` |

### Opción 1 — Terminal cPanel (recomendada)

1. cPanel → **Terminal** (o SSH si está habilitado)
2. Sube el script desde tu PC (FTP o `scp`):

   Archivo local: `deploy/production/patch-brizy-ibvp.php`

3. En el servidor:

```bash
cd /home4/iglesi22/public_html
php patch-brizy-ibvp.php
rm patch-brizy-ibvp.php
```

El script:

- Parchea `brizy-pro/main.php` y `content/placeholders/post-loop.php`
- Parchea `brizy/.../Registry.php`
- Activa Brizy + Brizy Pro si estaban off
- Recompila páginas **4068** (quienes-somos), **2105** (sermones), **5711** (articulos)
- **5673** (distintivos): solo sincroniza meta de versión; no `savePost()` (ver `BITACORA.md`)

### Opción 2 — Solo FTP / Administrador de archivos

Si no hay terminal, edita **3 archivos** en cPanel → **Administrador de archivos**:

#### 1. `wp-content/plugins/brizy-pro/main.php` (aprox. línea 438)

Buscar:

```php
$provider = new Brizy_Content_PlaceholderProvider($context);
```

Reemplazar por:

```php
$provider = Brizy_Content_PlaceholderProvider::getInstance($context);
```

#### 2. `wp-content/plugins/brizy-pro/content/placeholders/post-loop.php` (aprox. línea 26)

Mismo reemplazo en `getDynamicContentConfig()`.

#### 3. `wp-content/plugins/brizy/vendor/bagrinsergiu/content-placeholder/lib/Registry.php`

Copia el archivo ya parcheado desde el repo:

`backups/2026-06-16-wordpress/wp-content/plugins/brizy/vendor/bagrinsergiu/content-placeholder/lib/Registry.php`

Sube por FTP sobrescribiendo el original.

#### 4. Activar plugins (wp-admin)

**Plugins** → activar **Brizy** y **Brizy Pro**.

#### 5. Recompilar páginas Brizy

En wp-admin, abre cada página en el editor Brizy y guarda/publica, **o** sube y ejecuta `deploy/aws/brizy-regen.php` por terminal:

```bash
cd /home4/iglesi22/public_html
php brizy-regen.php
rm brizy-regen.php
```

(Ajusta rutas en `brizy-regen.php` si el `require` apunta a `/var/www/html`.)

---

## Verificación (checklist)

Abre en el navegador (modo incógnito):

| URL | Esperado |
|-----|----------|
| `/` | HTTP 200, home normal |
| `/quienes-somos/` | HTTP 200, sin texto `{{brizy_dc_post_loop` |
| `/distintivos/` | HTTP 200 |
| `/sermones/` | HTTP 200 |

En **Quiénes Somos** deben verse tarjetas con título, autor, fecha y botón **LEER MAS** (no código `{{...}}`).

Revisar log si algo falla:

```text
/home4/iglesi22/public_html/error_log
```

---

## Rollback

Si algo sale mal:

1. Restaurar backup FTP/BD del día
2. O revertir los 3 archivos desde `backups/2026-06-16-wordpress/`
3. O desactivar Brizy Pro renombrando la carpeta:

   `brizy-pro` → `brizy-pro.disabled`

   (El sitio puede cargar sin contenido dinámico; volverán los tags crudos en loops.)

---

## Fase B — Tras actualizar Brizy Pro

1. Backup de nuevo
2. Subir ZIP nuevo de Pro (no bajar Brizy free salvo que Brizy lo indique)
3. Comprobar versiones en **Plugins** (Pro debería acercarse a la rama 2.7)
4. Visitar `/quienes-somos/` — si HTTP 200 y sin tags, el parche manual puede **no** hacer falta
5. Si reaparece error 500, vuelve a ejecutar `patch-brizy-ibvp.php` o revisar `error_log`

---

## Archivos de referencia en este repo

| Archivo | Uso |
|---------|-----|
| `deploy/production/patch-brizy-ibvp.php` | Script todo-en-uno para producción |
| `deploy/production/package-v1.4.ps1` | Empaqueta release local (sin subir) |
| `deploy/production/upload-via-ftp.py` | Subida FTP (`--execute` cuando estés listo) |
| `docs/DESPLIEGUE_PRODUCCION.md` | Guía completa despliegue v1.4 |
| `deploy/aws/fix-brizy-pro-compat.sh` | Mismo parche en lab EC2 |
| `deploy/aws/brizy-regen.php` | Recompilar páginas Brizy |
| `deploy/aws/BRIZY_LAB.md` | Estado del lab |
| `docs/DIAGNOSTICO_ERROR_500.md` | Diagnóstico original |

---

## Notas

- El parche en `Registry.php` es seguro de repetir (el script detecta si ya está aplicado).
- Los `alt="{{brizy_dc_image_alt ...}}"` en algunas imágenes pueden quedar sin resolver; es cosmético si las imágenes se ven bien.
- Rotar contraseñas de cPanel/FTP si se compartieron en chats.
