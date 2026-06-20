# Checklist despliegue producción v1.4

Marcar cada ítem el día del despliegue. **No ejecutar hasta completar la sección «Antes».**

## Antes (día anterior o mismo día temprano)

- [ ] Lab OK: http://3.236.144.229/distintivos/ y /articulos/ y /sermones/
- [ ] Paquete generado: `deploy/production/release-v1.4.zip`
- [ ] Backup FTP producción descargado
- [ ] Backup MySQL producción exportado
- [ ] `credentials.local.json` probado (FTP conecta)
- [ ] Ventana de mantenimiento comunicada
- [ ] `ibvp-smtp-secrets.php` listo en servidor (opcional)

## Subida de archivos

- [ ] `wp-content/mu-plugins/ibvp-*.php` subidos
- [ ] `wp-content/mu-plugins/ibvp-site-header/` subido
- [ ] Scripts temporales en raíz `public_html/`

## Terminal cPanel

- [ ] `php patch-brizy-ibvp.php` — sin errores FATAL
- [ ] `php configure-ibvp-contact-forms.php` — 4 formularios, emailTo institucional
- [ ] `php activate-shortcodes.php` — shortcodes active: yes
- [ ] `bash fix-pdf-symlinks.sh` — symlinks creados
- [ ] `php post-deploy-verify.php` — todo PASS
- [ ] Scripts temporales eliminados (`rm patch-*.php` etc.)

## Verificación web

- [ ] `/` HTTP 200
- [ ] `/quienes-somos/` sin `{{brizy_dc_`
- [ ] `/distintivos/` grilla + paginación
- [ ] `/articulos/` grilla + paginación
- [ ] `/sermones/` videos con miniatura
- [ ] PDF descargable en un artículo distintivo
- [ ] Formulario CONTACTAR envía (revisar bandeja/spam)
- [ ] `error_log` sin errores nuevos críticos

## Cierre

- [ ] Bitácora actualizada
- [ ] Pendientes actualizados
- [ ] Tag Git `v1.4-prod` o nota en BITACORA (opcional)
