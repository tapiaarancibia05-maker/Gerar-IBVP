# Auditoría — Iglesia Bíblica de Valparaíso

**URL:** https://iglesiabiblicadevalparaiso.org/  
**Fecha revisión:** 2026-06-15  
**Proyecto:** Gerar (mejora web IBVP)

---

## 1. Resumen ejecutivo

| Aspecto | Estado |
|---------|--------|
| Página de inicio | ✅ Carga (HTTP 200) |
| Resto de páginas publicadas | 🔴 **Error 500** (fallo crítico WordPress) |
| Enlace menú «¿En qué creemos?» | 🔴 **404** (página no existe con esa URL) |
| Contenido y mensaje | ✅ Claro en home (misión, horarios, ubicación) |
| Prioridad inmediata | Reparar inner pages **o** replantear sitio en stack nuevo |

**Conclusión:** El sitio está **parcialmente roto**. Solo la home es usable; la navegación principal lleva a páginas caídas. Cualquier mejora visual debe ir acompañada de estabilidad técnica.

---

## 2. Información de la iglesia (contenido actual)

| Dato | Valor |
|------|-------|
| Nombre | Iglesia Bíblica de Valparaíso |
| Misión | Iglesia bíblica; hacer discípulos de Cristo |
| Pastor (sermones) | Rodrigo Ávila |
| Desde | 2020 |
| Estudio bíblico | Domingos 10:30 |
| Culto dominical | Domingos 11:30 |
| Lugar | Teatro IPA — Condell 1345, Valparaíso |
| Email | iglesiabiblicavalpo@gmail.com |
| Redes | Facebook, Instagram, YouTube |

### Bloques de contenido en home

- Hero con imagen Valparaíso + logo + eslogan
- Lista de sermones recientes (títulos con referencia bíblica)
- Sección bautizos (Mateo 28:19-20 RVR1960)
- Horarios dominicales
- Mapa / ubicación
- Footer: Nivaro theme, © 2021-2024, licencias y privacidad

---

## 3. Stack técnico detectado

| Componente | Detalle |
|------------|---------|
| CMS | **WordPress 6.9.4** |
| Servidor | Apache |
| Tema | **Nivaro** v1.0.3 |
| Constructor | **Brizy** (`brizy-blank-template`) |
| SEO | Yoast (schema.org, og:image) |
| Fuentes | Inter, Space Grotesk, Lora |
| API | REST `/wp-json/` disponible |
| Última modificación home | 2024-07-25 |

Imágenes en `/wp-content/uploads/` (2020–2025), logo SVG 2024.

---

## 4. Mapa de páginas (REST API + pruebas HTTP)

| Slug | Título aprox. | HTTP | Notas |
|------|---------------|------|-------|
| `/` (home) | Home | **200** | Única página estable |
| `/quienes-somos/` | ¿Quiénes somos? | **500** | Error crítico WP |
| `/distintivos/` | Distintivos / doctrina | **500** | Posible destino real de «¿En qué creemos?» |
| `/sermones/` | Sermones | **500** | |
| `/articulos/` | Artículos | **500** | |
| `/en-que-creemos/` | — | **404** | No existe en WP |
| `/contactenos/` | — | **404** | No existe (hay bloque contacto en home) |

**Menú visible en home:** solo 2 ítems — «¿Quienes Somos?» y «¿En Que Creemos?» — ambos problemáticos.

---

## 5. Problemas detectados

### 5.1 Críticos (bloquean uso)

1. **Error 500 en todas las páginas internas** — plugin, tema, Brizy o PHP; requiere acceso wp-admin / logs.
2. **Menú roto** — enlaces no llevan a contenido funcional.
3. **Página «¿En qué creemos?»** — URL del menú no coincide con páginas publicadas (`distintivos` existe pero también falla).

### 5.2 Contenido y marca

4. **Ortografía inconsistente:** «Biblica» vs «Bíblica», «Valaparaiso», «biblicos» sin tilde.
5. **Copyright footer:** «2021-2024 Nivaro» — desactualizado (2026).
6. **Yoast description:** «Otro sitio de WordPress» — placeholder sin personalizar.
7. **Sermones en home** — títulos con «I» en lugar de «|» como separador.

### 5.3 UX / diseño

8. Navegación muy limitada (2 enlaces) para un sitio con 5+ páginas en CMS.
9. Sin página de contacto dedicada (solo bloque en home).
10. Accesibilidad: varias imágenes con `alt=""` vacío.
11. Dependencia de Brizy + Nivaro — difícil mantenimiento sin licencias/soporte.

### 5.4 Oportunidades

12. Integrar **YouTube** (sermones en video) de forma visible.
13. Mapa Google Maps embebido (si no está en móvil).
14. Formulario de contacto o WhatsApp.
15. Página «En qué creemos» con doctrina clara (confesión, distintivos).
16. Blog/artículos y archivo de sermones con búsqueda.
17. Versión móvil y rendimiento (Lighthouse pendiente con acceso visual).

---

## 6. Rutas de mejora (decisión de proyecto)

### Opción A — Reparar WordPress actual

- Acceso hosting + wp-admin + `debug.log`
- Desactivar plugins, probar tema por defecto, revisar Brizy
- Corregir menús y slugs
- **Pros:** menos migración de contenido  
- **Contras:** deuda técnica Brizy/Nivaro

### Opción B — WordPress limpio (tema moderno)

- Export contenido (WXR), reimportar en WP nuevo
- Tema block (Twenty Twenty-Five) o GeneratePress/Kadence
- Sin Brizy; editor nativo o Elementor ligero
- **Pros:** CMS familiar para la iglesia  
- **Contras:** migración manual

### Opción C — Sitio nuevo (Next.js / Astro / HTML)

- Contenido en Markdown o headless WP
- Repo en `Gerar/src`, deploy Vercel/Netlify
- **Pros:** control total, rápido, mantenible por desarrollador  
- **Contras:** la iglesia no edita sin panel o CMS headless

**Recomendación inicial:** definir si la iglesia necesita **autogestión** (→ A o B) o **sitio fijo mantenido por el equipo** (→ C).

---

## 7. Contenido a rescatar para el nuevo sitio

- [ ] Textos misión y horarios
- [ ] Dirección Teatro IPA + mapa
- [ ] Email y redes sociales
- [ ] Imágenes: logo SVG, Valparaíso hero, pastor Rodrigo
- [ ] Lista de sermones (títulos + pasajes)
- [ ] Texto bautizos / Mateo 28:19-20
- [ ] Páginas: quiénes somos, distintivos/doctrina, sermones, artículos (exportar cuando WP funcione o desde backup)

---

## 8. Próximos pasos sugeridos

1. Obtener **acceso wp-admin** y hosting (cPanel / FTP / SSH).
2. Reproducir error 500 y leer `wp-content/debug.log`.
3. Decidir opción A, B o C con la iglesia.
4. Inventariar redes (URLs YouTube, Facebook, Instagram).
5. Wireframe nuevo: Home, Quiénes somos, Doctrina, Sermones, Contacto.
6. Implementar en `Gerar/src` según stack elegido.

---

## Referencias

- Sitio: https://iglesiabiblicadevalparaiso.org/
- WP REST páginas: https://iglesiabiblicadevalparaiso.org/wp-json/wp/v2/pages
