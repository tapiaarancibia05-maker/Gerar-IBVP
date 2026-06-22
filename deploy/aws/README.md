# Laboratorio WordPress IBVP en AWS

Ambiente de prueba aislado (cuenta estudiante `cristian`, región `us-east-1`) para reproducir y corregir el error 500 de Brizy sin tocar producción en HostGator.

## Recursos creados

| Recurso | Valor |
|---------|-------|
| EC2 | `i-0bc088849c36284cf` (`t3.small`, Ubuntu 24.04) |
| IP pública | **http://98.93.93.128** (cambia al reiniciar EC2; **IP canónica:** `deploy/aws/LAB_IP`) |
| Security group | `sg-0ef053762d0ab095a` (22, 80, 443) |
| Key pair | `gerar-ibvp-lab` → `created/gerar-ibvp-lab.pem` |
| Metadata | `created/compute-us-east-1.json` |

## IP del lab (importante)

Tras **apagar/encender** la EC2 la IP pública cambia. La IP actual del proyecto está en:

```
deploy/aws/LAB_IP          → 98.93.93.128
```

**URL del sitio:** http://98.93.93.128/

Si reiniciaste la instancia:

```powershell
# 1) Actualizar LAB_IP (consulta AWS y guarda el archivo)
powershell -File deploy/aws/get-lab-ip.ps1

# 2) En el servidor, ajustar WordPress
scp -i deploy/aws/created/gerar-ibvp-lab.pem deploy/aws/fix-lab-site-url.sh ubuntu@<NUEVA_IP>:/tmp/
ssh -i deploy/aws/created/gerar-ibvp-lab.pem ubuntu@<NUEVA_IP> "bash /tmp/fix-lab-site-url.sh <NUEVA_IP>"
```

Los scripts `install-ibvp-mu-plugins.ps1`, `install-ibvp-header.ps1` e `install-ibvp-smtp.ps1` leen `LAB_IP` por defecto.

## Stack en el servidor

- Apache 2.4 + PHP 8.3 + MariaDB 10.11
- WordPress core (wordpress.org latest) + `wp-content` del backup FTP local
- Base de datos vacía: `gerar_wp` / usuario `gerar_wp`
- Contraseña BD lab: ver `wp-config-lab.php` local (no commitear) o variable `GERAR_DB_PASS` en bootstrap

## Scripts

```powershell
cd deploy\aws

# 1) Crear EC2 (idempotente: reutiliza instancia si ya existe)
powershell -ExecutionPolicy Bypass -File .\create-wordpress-lab.ps1

# 2) Bootstrap LAMP + subir archivos WordPress
powershell -ExecutionPolicy Bypass -File .\deploy-wordpress-lab.ps1
```

## SSH

```bash
ssh -i deploy/aws/created/gerar-ibvp-lab.pem ubuntu@98.93.93.128
```

### Tras apagar/encender EC2

La IP pública cambia. Actualizar URLs en WordPress:

```bash
# En el servidor (pasar la IP nueva como argumento)
sudo bash /tmp/fix-lab-site-url.sh 3.226.255.54
```

Script local: `deploy/aws/fix-lab-site-url.sh` (subir por `scp` si hace falta).

Credenciales MariaDB en el servidor: `/root/gerar-lab.env`

## Sincronizar base de datos desde producción

Copia la BD actual de HostGator al lab (autoriza IP del EC2 en MySQL remoto vía cPanel y hace `mysqldump` desde el servidor):

```powershell
python scripts/fetch-wp-config-ftp.py   # si no existe backups/wp-config-production.php
python scripts/sync-production-db-to-lab.py
```

Tras importar, el lab debe mostrar el mismo contenido que producción (con URLs apuntando a la IP del lab).

## Importar base de datos (manual alternativo)

1. En **cPanel HostGator** → phpMyAdmin → base `iglesi22_prod_ibvalparaiso`
2. Exportar → SQL (comprimido si es grande)
3. Subir al EC2:
   ```bash
   scp -i deploy/aws/created/gerar-ibvp-lab.pem dump.sql.gz ubuntu@98.81.14.242:/tmp/
   ```
4. Importar en el lab:
   ```bash
   ssh -i deploy/aws/created/gerar-ibvp-lab.pem ubuntu@98.81.14.242
   gunzip -c /tmp/dump.sql.gz | sudo mysql gerar_wp
   ```
5. Ajustar URLs (si el dump trae dominio de producción):
   ```bash
   sudo mysql gerar_wp -e "UPDATE ibv_options SET option_value='http://98.81.14.242' WHERE option_name IN ('siteurl','home');"
   ```
   O usar WP-CLI / plugin Better Search Replace si hace falta en posts.

Tras importar, el sitio debería cargar con el mismo error Brizy que producción, listo para probar actualización de Brizy Pro.

## Cabecera nativa en páginas Brizy

Las páginas con plantilla Brizy en blanco no incluyen el header de Nivaro (logo, nombre y menú). El mu-plugin `deploy/wordpress/mu-plugins/ibvp-site-header.php` lo restaura con HTML/CSS nativo.

Instalar o actualizar en el lab:

```powershell
powershell -ExecutionPolicy Bypass -File deploy\aws\install-ibvp-header.ps1
# o: bash deploy/aws/install-ibvp-header.sh 3.238.205.51
```

Menú: «¿Quienes Somos?» → `/quienes-somos/`, «¿En Que Creemos?» → `/distintivos/`.

## Coste y apagado

Para evitar cargos cuando no se use:

```powershell
aws ec2 stop-instances --instance-ids i-0bc088849c36284cf --profile cristian --region us-east-1
```

Para eliminar todo (EIP, volumen, instancia): terminar la instancia desde consola AWS o CLI y liberar la IP elástica si aplica.

## Estado actual (2026-06-17)

- [x] EC2 + SG + key + EIP
- [x] LAMP instalado
- [x] WordPress core + wp-content (Brizy presente)
- [x] wp-config.php apuntando al lab
- [x] Import SQL desde HostGator (sync-production-db-to-lab.py)
- [x] Permalinks / .htaccess
- [ ] Verificar páginas internas y fix Brizy Pro en lab
