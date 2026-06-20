# Empaqueta release v1.4 para producción (NO sube al servidor).
# Uso: powershell -ExecutionPolicy Bypass -File deploy/production/package-v1.4.ps1

$ErrorActionPreference = "Stop"
$Root = Split-Path (Split-Path $PSScriptRoot -Parent) -Parent
$ReleaseDir = Join-Path $PSScriptRoot "release-v1.4"
$MuSrc = Join-Path $Root "deploy/wordpress/mu-plugins"
$ZipPath = Join-Path $PSScriptRoot "release-v1.4.zip"

Write-Host "-> Preparando paquete v1.4 en $ReleaseDir"

if (Test-Path $ReleaseDir) {
    Remove-Item $ReleaseDir -Recurse -Force
}
New-Item -ItemType Directory -Path $ReleaseDir | Out-Null
New-Item -ItemType Directory -Path (Join-Path $ReleaseDir "mu-plugins/ibvp-site-header") | Out-Null

# Mu-plugins
$muFiles = @(
    "ibvp-site-header.php",
    "ibvp-brizy-downloads.php",
    "ibvp-contact-forms.php",
    "ibvp-smtp-mail.php",
    "ibvp-youtube-sermons.php",
    "ibvp-latest-articles.php"
)
foreach ($f in $muFiles) {
    Copy-Item (Join-Path $MuSrc $f) (Join-Path $ReleaseDir "mu-plugins/$f")
}

$headerAssets = @(
    "ibvp-header.css", "ibvp-header.js",
    "ibvp-brizy-ui.css",
    "ibvp-contact-form.css", "ibvp-contact-form.js"
)
foreach ($f in $headerAssets) {
    Copy-Item (Join-Path $MuSrc "ibvp-site-header/$f") (Join-Path $ReleaseDir "mu-plugins/ibvp-site-header/$f")
}

# Scripts de despliegue (raíz public_html)
$deployScripts = @(
    "patch-brizy-ibvp.php",
    "brizy-regen.php",
    "configure-ibvp-contact-forms.php",
    "activate-shortcodes.php",
    "fix-pdf-symlinks.sh",
    "post-deploy-verify.php",
    "run-production-deploy.sh",
    "ibvp-smtp-secrets.php.example",
    "CHECKLIST.md"
)
foreach ($f in $deployScripts) {
    Copy-Item (Join-Path $PSScriptRoot $f) (Join-Path $ReleaseDir $f)
}

# Documentación incluida en el paquete
Copy-Item (Join-Path $Root "docs/DESPLIEGUE_PRODUCCION.md") (Join-Path $ReleaseDir "DESPLIEGUE_PRODUCCION.md")

# MANIFEST
$manifest = @"
IBVP Production Release v1.4
Generated: $(Get-Date -Format 'yyyy-MM-dd HH:mm:ss')
Git tag reference: v1.4
Lab validated: http://3.236.144.229/

MU-PLUGINS (destino: wp-content/mu-plugins/)
$(($muFiles | ForEach-Object { "  - $_" }) -join "`n")
  - ibvp-site-header/ ($($headerAssets -join ', '))

SCRIPTS TEMPORALES (raíz public_html, eliminar tras ejecutar)
  - patch-brizy-ibvp.php
  - configure-ibvp-contact-forms.php
  - activate-shortcodes.php
  - fix-pdf-symlinks.sh
  - post-deploy-verify.php
  - run-production-deploy.sh (orquesta los anteriores)

OPCIONAL
  - ibvp-smtp-secrets.php.example -> copiar a mu-plugins/ibvp-smtp-secrets.php

NO INCLUIDO (hacer antes del despliegue)
  - Backup FTP producción
  - Backup MySQL producción
"@
Set-Content -Path (Join-Path $ReleaseDir "MANIFEST.txt") -Value $manifest -Encoding UTF8

if (Test-Path $ZipPath) {
    Remove-Item $ZipPath -Force
}
Compress-Archive -Path "$ReleaseDir\*" -DestinationPath $ZipPath -Force

Write-Host "OK: Paquete listo"
Write-Host "  Carpeta: $ReleaseDir"
Write-Host "  ZIP:     $ZipPath"
Write-Host ""
Write-Host "Siguiente paso: leer docs/DESPLIEGUE_PRODUCCION.md (NO subir hasta backup)"
