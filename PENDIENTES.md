# Pendientes — Gerar (IBVP)

> **Última actualización:** 2026-06-20 (despliegue producción v1.4)  
> **Lab activo:** http://98.93.93.128/  
> **Producción:** https://iglesiabiblicadevalparaiso.org/ (v1.4 desplegado)

---

## Para retomar después (producción Brizy)

| # | Prioridad | Tarea | Estado | Notas |
|---|-----------|-------|--------|-------|
| 1 | 🔴 Alta | **Aplicar parche Brizy + mu-plugins v1.4 en producción** | ✅ Hecho 2026-06-20 | FTP + deploy web (`run-web-deploy.py`); SSH no disponible en HostGator |
| 2 | 🔴 Alta | Actualizar Brizy Pro (ZIP licencia) | ⏸️ Después del #1 | Fix definitivo; requiere descarga desde cuenta Brizy |

**Al desplegar:** backup FTP + MySQL → subir `release-v1.4` → deploy web o Terminal → checklist `deploy/production/CHECKLIST.md`

---

## Abiertos

| # | Prioridad | Tarea | Estado |
|---|-----------|-------|--------|
| 3 | 🔴 Alta | **Configurar envío del formulario CONTACTAR** (`/distintivos/`) | ✅ Hecho 2026-06-20 | SMTP HostGator `formularios@` → `iglesiabiblicavalpo@gmail.com` |
| 4 | 🟡 Media | Decidir estrategia largo plazo: mantener WP / sitio nuevo | [ ] |
| 5 | 🟡 Media | Recopilar URLs redes (YouTube, Facebook, Instagram) | [ ] |
| 6 | 🟡 Media | Exportar contenido de páginas caídas (backup o WXR) | [ ] |
| 7 | 🟡 Media | Wireframe: Home, Quiénes somos, Doctrina, Sermones, Contacto | [ ] |
| 8 | 🟢 Baja | Corregir textos (tildes, copyright 2026) | [ ] |
| 9 | 🟢 Baja | Inicializar Git + GitHub | [x] 2026-06-16 |

### Detalle — Formulario CONTACTAR (pendiente #3)

El botón **CONTACTAR** en `/distintivos/` envía datos vía Brizy a:

`wp-admin/admin-ajax.php?action=brizy_submit_form` (form ID: `bMqnwaRe8URe`).

**Hoy en el lab no llega a ningún correo:** el proyecto Brizy activo no tiene integraciones de formulario configuradas (`forms: 0` en meta del proyecto).

**Al configurar en Brizy (Editor → Formularios → integración «WordPress»):**

| Destino sugerido | Correo |
|------------------|--------|
| Institucional (footer del sitio) | `iglesiabiblicavalpo@gmail.com` |
| Referencia formularios antiguos | `jpsepulvedaf@gmail.com` |
| Admin WordPress lab (solo pruebas) | `rodrigoavilaleal@gmail.com` |

**Pasos recomendados:**

1. Brizy → proyecto → formulario `bMqnwaRe8URe` → integración **WordPress** → `emailTo` = correo elegido.
2. Probar envío en lab y confirmar recepción (revisar spam; en EC2 puede fallar `wp_mail` sin SMTP).
3. Si hace falta, plugin SMTP (ej. WP Mail SMTP) o integración SMTP de Brizy Pro.
4. Repetir configuración en **producción** al aplicar parche #1.

**Campos del formulario:** Nombre y Apellido, Correo Electrónico, Teléfono o Celular, Comentarios (todos obligatorios).

---

## Hecho

| Fecha | Tarea |
|-------|-------|
| 2026-06-15 | Carpeta de trabajo Gerar creada |
| 2026-06-16 | Acceso cPanel OK; diagnóstico Brizy/Brizy Pro; backup FTP + repo GitHub |
| 2026-06-17 | **v1.2** — lab Brizy OK, guía producción, dump BD lab local, EC2 apagado, push GitHub |
| 2026-06-18 | **v1.3** — mu-plugins IBVP, `/distintivos/` restaurado (grilla + contacto), textos ES hero/contacto, PDFs y shortcodes, posts demo a papelera, cabecera contextual, documentación formulario |
| 2026-06-03 | **v1.4** — listados `/distintivos/`, `/articulos/`, `/sermones/` corregidos; layout HTML Brizy normalizado; sin autor en tarjetas; paginación; respaldo BD lab + tag Git `v1.4` |
