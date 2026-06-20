# Iglesia Bíblica de Valparaíso — Mejoras al sitio web

**Informe para la congregación** · Junio 2026  
**Sitio:** https://iglesiabiblicadevalparaiso.org/  
**Informe técnico completo:** `INFORME_ANTES_DESPUES_IBVP.md`

---

## ¿Qué pasaba antes?

El sitio web **solo funcionaba bien en la página de inicio**. Al hacer clic en «¿Quiénes somos?», «Distintivos», «Sermones» o «Artículos», la página **no cargaba** (error del sistema) o mostraba contenido incompleto.

Además:

- Los enlaces del menú no llevaban a páginas útiles.
- En la sección de distintivos faltaba la lista de temas o se veía desordenada.
- Algunos botones de «Descargar PDF» no funcionaban.
- Había textos de relleno (Lorem ipsum) y contenido de prueba.

---

## ¿Qué se logró?

En un **ambiente de prueba seguro** (sin tocar aún el sitio público en HostGator), el equipo restauró y mejoró el sitio. Hoy ese ambiente permite:

| Sección | Situación actual (pruebas) |
|---------|--------------------------|
| **Inicio** | Carga correctamente |
| **¿Quiénes somos?** | Biografía del pastor y horarios visibles |
| **Distintivos** | Lista de temas con imagen, título, fecha y resumen; páginas 1, 2 y 3 |
| **Artículos** | Listado ordenado con el mismo estilo visual |
| **Sermones** | Videos del canal de YouTube con miniaturas |
| **Descargar PDF** | Botones operativos en los artículos de distintivos |
| **Contáctenos** | Formulario visible; envío de correo en configuración |

En total, **23 páginas** del sitio responden correctamente en las pruebas.

---

## Mejoras visibles para quien visita el sitio

1. **Cabecera unificada** con logo de la iglesia y menú claro (Inicio, ¿Quiénes somos?, Recursos).
2. **Tarjetas de artículos** con diseño limpio: imagen en blanco y negro, título en color institucional, fecha y texto breve.
3. **Sin barra de autor** en listas de distintivos y artículos (antes aparecía una franja gris repetitiva).
4. **Textos en español** en el encabezado y contacto de distintivos (se quitó texto de relleno en inglés).
5. **Secciones de Reuniones, Ubicación y Contáctenos** al final de las páginas, como en el diseño original.

---

## ¿Qué falta?

| Tarea | Importancia |
|-------|-------------|
| **Publicar los arreglos en el sitio real** (HostGator) | Alta — requiere respaldo y ventana de mantenimiento |
| Corregir 5 PDFs de declaraciones doctrinales (nombres de archivo) | Alta |
| Confirmar que el formulario de contacto llegue al correo `iglesiabiblicavalpo@gmail.com` | Alta |
| Ajustar tildes en menú y descripción en Google | Media |
| Actualizar año en el pie de página (2026) | Baja |

---

## Próximo paso recomendado

1. Hacer **copia de seguridad** del sitio actual (archivos y base de datos).
2. Aplicar el paquete de mejoras **v1.4** en producción (proceso documentado, duración estimada 15–30 minutos).
3. Revisar juntos las páginas principales en el navegador.
4. Probar el formulario de contacto con un mensaje de prueba.

---

## Resumen en una frase

*Pasamos de un sitio donde casi ninguna página interna funcionaba a uno navegable, con distintivos, artículos y sermones presentables; falta llevar esos arreglos al sitio público que usa la iglesia hoy.*

---

*Documento derivado del trabajo del proyecto Gerar (Duoc UC / equipo técnico). Repositorio: Gerar-IBVP en GitHub.*
