# Mockup local — Iglesia Bíblica de Valparaíso

Vista previa estática para mostrar al cliente. Replica la estructura del diseño anterior (capturas WhatsApp) con contenido en **español**.

## Cómo abrir

### Opción 1 — Doble clic
Abrir `index.html` en el navegador (Chrome, Edge, Brave).

### Opción 2 — Servidor local (recomendado)
```powershell
cd "C:\Users\tapia\Documentos\Gerar\src\mockup"
python -m http.server 5500
```
Luego abrir: **http://localhost:5500**

## Páginas incluidas

| Archivo | Contenido |
|---------|-----------|
| `index.html` | Inicio: hero slider, últimos sermones, horarios |
| `quienes-somos.html` | Hero + biografía Rodrigo Ávila |
| `declaracion-doctrinal.html` | Doctrina (muestra; texto completo pendiente) |
| `contacto.html` | Formulario + mapa + datos |

## Diseño replicado

- Header azul con logo circular, menú RECURSOS / QUIÉNES SOMOS / EN QUÉ CREEMOS
- Dropdowns en Recursos y En qué creemos
- Buscador «Buscar…» e iconos sociales
- Hero con imagen Valparaíso y overlay azul
- Tarjetas de sermones (3 columnas, B/N, Rodrigo Ávila)
- Tipografía serif (Lora) + sans (Inter)
- Página contacto con formulario en español

## Pendiente para producción

- [ ] URLs reales de Facebook, YouTube, Instagram
- [ ] Texto completo declaraciones doctrinales (6 documentos)
- [ ] Páginas Distintivos, Artículos, Archivo sermones
- [ ] Imágenes propias en carpeta `assets/` (ahora usa CDN del sitio actual + Unsplash)
- [ ] Formulario funcional (email o WordPress)
- [ ] Quitar banner naranja «Mockup»

## Nota

La franja naranja superior indica que es **vista previa**, no el sitio en línea.
