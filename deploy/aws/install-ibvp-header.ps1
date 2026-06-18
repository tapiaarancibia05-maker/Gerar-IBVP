param(
    [string]$LabIp = "3.238.205.51",
    [string]$KeyPath = "deploy/aws/created/gerar-ibvp-lab.pem"
)

$ErrorActionPreference = "Stop"
$Root = Split-Path (Split-Path $PSScriptRoot -Parent) -Parent
$Key = Join-Path $Root $KeyPath
$Remote = "ubuntu@$LabIp"

Write-Host "-> Subiendo ibvp-site-header a $LabIp..."
ssh -i $Key $Remote "rm -rf /tmp/ibvp-header-deploy && mkdir -p /tmp/ibvp-header-deploy/ibvp-site-header"
scp -i $Key -r `
    (Join-Path $Root "deploy/wordpress/mu-plugins/ibvp-site-header.php") `
    "${Remote}:/tmp/ibvp-header-deploy/"
scp -i $Key `
    (Join-Path $Root "deploy/wordpress/mu-plugins/ibvp-site-header/ibvp-header.css") `
    (Join-Path $Root "deploy/wordpress/mu-plugins/ibvp-site-header/ibvp-header.js") `
    (Join-Path $Root "deploy/wordpress/mu-plugins/ibvp-site-header/ibvp-brizy-ui.css") `
    "${Remote}:/tmp/ibvp-header-deploy/ibvp-site-header/"

ssh -i $Key $Remote "sudo cp /tmp/ibvp-header-deploy/ibvp-site-header.php /var/www/html/wp-content/mu-plugins/ && sudo cp /tmp/ibvp-header-deploy/ibvp-site-header/* /var/www/html/wp-content/mu-plugins/ibvp-site-header/ && sudo chown -R www-data:www-data /var/www/html/wp-content/mu-plugins/ibvp-site-header.php /var/www/html/wp-content/mu-plugins/ibvp-site-header && rm -rf /tmp/ibvp-header-deploy && curl -sL http://127.0.0.1/quienes-somos/ | grep -o 'ibvp-header__link-label' | head -3"

Write-Host "OK: header instalado en http://$LabIp/"
