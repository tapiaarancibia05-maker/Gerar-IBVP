# Pendientes — Gerar (IBVP)

## Para retomar después (producción Brizy)

| # | Prioridad | Tarea | Estado | Notas |
|---|-----------|-------|--------|-------|
| 1 | 🔴 Alta | **Aplicar parche Brizy en producción** | ⏸️ Pendiente | Lab OK en http://98.81.14.242/quienes-somos/ — guía: `docs/FIX_BRIZY_PRODUCCION.md` — script: `deploy/production/patch-brizy-ibvp.php` |
| 2 | 🔴 Alta | Actualizar Brizy Pro (ZIP licencia) | ⏸️ Después del #1 | Fix definitivo; requiere descarga desde cuenta Brizy |

**Al retomar:** backup → subir `patch-brizy-ibvp.php` → Terminal cPanel → verificar `/quienes-somos/` y `/distintivos/`.

---

## Abiertos

| # | Prioridad | Tarea | Estado |
|---|-----------|-------|--------|
| 3 | 🟡 Media | Decidir estrategia largo plazo: mantener WP / sitio nuevo | [ ] |
| 4 | 🟡 Media | Recopilar URLs redes (YouTube, Facebook, Instagram) | [ ] |
| 5 | 🟡 Media | Exportar contenido de páginas caídas (backup o WXR) | [ ] |
| 6 | 🟡 Media | Wireframe: Home, Quiénes somos, Doctrina, Sermones, Contacto | [ ] |
| 7 | 🟢 Baja | Corregir textos (tildes, copyright 2026) | [ ] |
| 8 | 🟢 Baja | Inicializar Git + GitHub | [x] 2026-06-16 |

## Hecho

| Fecha | Tarea |
|-------|-------|
| 2026-06-15 | Carpeta de trabajo Gerar creada |
| 2026-06-16 | Acceso cPanel OK; diagnóstico Brizy/Brizy Pro; backup FTP + repo GitHub |
| 2026-06-17 | Parche Brizy validado en lab AWS; guía producción `FIX_BRIZY_PRODUCCION.md` (aplicación en HostGator **pospuesta**) |
