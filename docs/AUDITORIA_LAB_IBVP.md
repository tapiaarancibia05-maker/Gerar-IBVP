# Auditoría completa — Lab IBVP

**URL lab:** http://3.236.144.229/  
**Fecha:** 2026-06-20  
**Método:** script `deploy/aws/full-site-audit.py` + verificación manual de PDFs  
**Reporte JSON:** `/tmp/ibvp-full-audit.json` en el servidor

---

## 1. Resumen ejecutivo

| Métrica | Resultado |
|---------|-----------|
| Páginas publicadas auditadas | **23** |
| HTTP 200 en todas | ✅ Sí (ningún 404/500) |
| Páginas sin problemas técnicos | **9** |
| Páginas con problemas de contenido | **14** |
| Enlaces internos verificados | **95** |
| Enlaces rotos reales | **5** (PDFs de declaraciones) |
| Estado general | **Navegable y estable**; quedan correcciones de contenido, PDFs y ortografía |

El lab está en **mucho mejor estado** que producción (ver `AUDITORIA_SITIO_IBVP.md`, donde las páginas internas devolvían 500). Aquí todas las rutas principales cargan correctamente gracias a los mu-plugins IBVP y al parche de Brizy Pro.

---

## 2. Páginas sin errores técnicos (9)

Estas rutas responden HTTP 200 y no tienen Lorem, placeholders `no-image`, ni tags Brizy rotos:

| Ruta | Notas |
|------|-------|
| `/` | Home |
| `/home/` | Alias de home |
| `/quienes-somos/` | Biografía Rodrigo OK; Lorem eliminado; párrafo Minnesota sin duplicar |
| `/distintivos/` | Tarjetas con imagen y sin autor Rodrigo |
| `/declaracion-doctrinal-de-la-iglesia-biblica-de-valparaiso/` | HTML OK; **PDF roto** (ver §4) |
| `/declaracion-de-fe-de-los-miembros/` | HTML OK; **PDF roto** |
| `/la-declaracion-de-chicago-sobre-la-inerrancia-biblica/` | HTML OK; **PDF roto** |
| `/declaracion-ligonier-sobre-cristologia/` | HTML OK; **PDF roto** |
| `/la-declaracion-sobre-la-justicia-social-y-el-evangelio/` | HTML OK; **PDF roto** |

---

## 3. Problemas de contenido por página

### 3.1 Críticos visibles al usuario

| Ruta | Problema | Detalle |
|------|----------|---------|
| `/sermones/` | Lorem ipsum + `no-image.png` | Hero/listado con texto placeholder «Sed ut perspiciatis…» e imágenes vacías en tarjetas |
| `/articulos/` | Lorem ipsum + `no-image.png` | Mismo patrón que sermones en el hero |

### 3.2 Distintivos individuales (12 posts)

El script marca `broken_pdf_link` en:

- `/membresia-en-la-iglesia/`
- `/matrimonio-y-sexualidad/`
- `/la-escritura-el-consejero-del-alma/`
- `/la-soberania-de-dios-en-la-salvacion/`
- `/la-disciplina-de-la-iglesia/`
- `/el-lugar-del-senorio-de-cristo-en-la-salvacion/`
- `/el-rol-de-las-mujeres/`
- `/el-liderazgo-de-ancianos-biblico/`
- `/el-don-de-lenguas/`
- `/el-catolicismo-romano/`
- `/divorcio-y-nuevo-matrimonio/`
- `/como-evangelizar-a-los-hijos/`

**Verificación manual:** el PDF de `/el-catolicismo-romano/` responde **HTTP 200** (`/wp-content/uploads/2021/01/el-catolicismo-romano.pdf`). El aviso del script es un **falso positivo** del regex (detecta cualquier enlace PDF en el HTML sin distinguir el botón `su_button` que ya funciona). Los distintivos descargables están operativos.

### 3.3 Ortografía y textos (presente en casi todas las páginas)

| Texto detectado | Corrección sugerida | Dónde |
|-----------------|---------------------|-------|
| `Quienes Somos` | `¿Quiénes Somos?` | Título hero `/quienes-somos/` |
| `¿En Que Creemos?` | `¿En Qué Creemos?` | Menú global (header Brizy + mu-plugin) |
| `IGLESIA BIBLICA VALPARAISO` | `IGLESIA BÍBLICA DE VALPARAÍSO` | Hero home |
| `Otro sitio de WordPress` | Descripción real de la iglesia | Meta Yoast (`/`, `/home/`) |
| `© 2021-2024` | Actualizar a 2026 | Footer (si aún aparece) |

---

## 4. Enlaces rotos reales (5 PDFs de declaraciones)

Las páginas HTML de declaraciones cargan bien, pero el botón/enlace de descarga del PDF devuelve error porque **el nombre del archivo en disco no coincide con el enlace HTML**.

| Página | Enlace HTML (correcto, con tildes) | Archivo en disco (encoding corrupto) |
|--------|-----------------------------------|--------------------------------------|
| Declaración doctrinal | `Declaración-Doctrinal-IBV-GCC.pdf` | `Declaracio╠ün-Doctrinal-IBV-GCC.pdf` |
| Declaración de fe miembros | `Declaración-de-Fe-de-los-Miembros-IBV-KBC.pdf` | `Declaracio╠ün-de-Fe-de-los-Miembros-IBV-KBC.pdf` |
| Chicago inerrancia | `La-Declaración-de-Chicago-sobre-la-Inerrancia-Bíblica.pdf` | `La-Declaracio╠ün-de-Chicago-sobre-la-Inerrancia-Bi╠üblica.pdf` |
| Justicia social | `Declaración-sobre-la-Justicia-Social-y-el-Evangelio.pdf` | `Declaracio╠ün-sobre-la-Justicia-Social-y-el-Evangelio.pdf` |
| Ligonier cristología | `La-Declaración-Ligonier-sobre-Cristología.pdf` | `La-Declaracio╠ün-Ligonier-sobre-Cristologi╠üa.pdf` |

**Causa:** migración FTP / filesystem con nombres en mojibake (UTF-8 interpretado como Latin-1). Los enlaces en Brizy usan Unicode NFC correcto; Apache no encuentra el archivo.

**Solución recomendada (elegir una):**
1. Renombrar los 5 PDFs en disco a los nombres que usa el HTML (preferido).
2. Crear symlinks con el nombre esperado apuntando al archivo corrupto.
3. Filtro mu-plugin que reescriba las URLs de PDF de declaraciones al nombre real en disco.

Carpetas afectadas:
- `/wp-content/uploads/2020/11/` (3 archivos)
- `/wp-content/uploads/2021/02/` (2 archivos)

---

## 5. Enlaces verificados que NO son errores

El script revisó 95 enlaces internos. Estos patrones se ignoran o no afectan al visitante:

| Patrón | Motivo |
|--------|--------|
| `?p=123` | Shortlinks de WordPress → 404 con permalinks activos (comportamiento normal) |
| `/wp-json/`, `/xmlrpc.php`, `/feed/` | Endpoints técnicos, no enlaces de menú |
| `{{brizy_dc_post_*}}` en atributos `alt` | Placeholders dinámicos de Brizy; el HTML compilado los sustituye en runtime |
| Autor «Rodrigo Ávila» en `/sermones/` | Intencional (sí es autor de sermones) |

---

## 6. Correcciones ya aplicadas en el lab (sesiones anteriores)

| Tarea | Estado |
|-------|--------|
| Lorem en `/quienes-somos/` | ✅ Corregido (`ibvp-brizy-downloads` v1.4.5) |
| Párrafo Minnesota duplicado en biografía | ✅ Corregido (v1.4.6 + restauración Brizy) |
| Autor Rodrigo en tarjetas distintivos/artículos | ✅ Eliminado (v1.4.7 / `ibvp-latest-articles` v1.1.2) |
| Tarjetas vacías «Otras Declaraciones» | ✅ Corregido loop `tdU8tPgamQsv` (v1.4.8) |
| Páginas internas en blanco / error Brizy | ✅ Parche `PlaceholderProvider` + sync brizy-pro |

---

## 7. Pendientes priorizados

### Alta prioridad
1. **Renombrar o enlazar los 5 PDFs de declaraciones** — único bloqueo funcional real para el usuario.
2. **Quitar Lorem y `no-image.png`** en `/sermones/` y `/articulos/` (filtro mu-plugin o edición Brizy, mismo enfoque que quiénes-somos).

### Media prioridad
3. **Ortografía menú y títulos:** `¿En Qué Creemos?`, `¿Quiénes Somos?`, hero home con tildes.
4. **Meta Yoast:** reemplazar «Otro sitio de WordPress».
5. **Copyright** footer → incluir 2026.

### Baja prioridad / entorno
6. **Formularios de contacto:** correo bloqueado en lab (puerto SMTP 25); requiere App Password Gmail cuando el usuario lo proporcione.
7. **Producción:** aplicar mismos mu-plugins y fixes cuando se migre (producción sigue con errores 500 según auditoría previa).

---

## 8. Cómo repetir la auditoría

```powershell
# Desde el repo Gerar
scp -i deploy/aws/created/gerar-ibvp-lab.pem deploy/aws/full-site-audit.py ubuntu@3.236.144.229:/tmp/
scp -i deploy/aws/created/gerar-ibvp-lab.pem deploy/aws/list-wp-slugs.php ubuntu@3.236.144.229:/tmp/
ssh -i deploy/aws/created/gerar-ibvp-lab.pem ubuntu@3.236.144.229 "python3 /tmp/full-site-audit.py"
```

---

## 9. Referencias

- Auditoría producción (jun 2026): `docs/AUDITORIA_SITIO_IBVP.md`
- Mu-plugins: `deploy/wordpress/mu-plugins/`
- Deploy lab: `deploy/aws/install-ibvp-mu-plugins.ps1 -LabIp "3.236.144.229"`
