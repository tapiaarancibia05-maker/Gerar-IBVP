param(
    [string]$LabIp = "",
    [string]$KeyPath = "deploy/aws/created/gerar-ibvp-lab.pem"
)

$ErrorActionPreference = "Stop"
$Root = Split-Path (Split-Path $PSScriptRoot -Parent) -Parent
if (-not $LabIp) {
    $LabIp = (Get-Content (Join-Path $PSScriptRoot "LAB_IP") -Raw).Trim()
}
$Key = Join-Path $Root $KeyPath
$Remote = "ubuntu@$LabIp"
$Mu = Join-Path $Root "deploy/wordpress/mu-plugins"

Write-Host "-> Subiendo mu-plugins IBVP a $LabIp..."
ssh -i $Key $Remote "mkdir -p /tmp/ibvp-mu-deploy/ibvp-site-header"
scp -i $Key `
    (Join-Path $Mu "ibvp-site-header.php") `
    (Join-Path $Mu "ibvp-brizy-downloads.php") `
    (Join-Path $Mu "ibvp-contact-forms.php") `
    (Join-Path $Mu "ibvp-smtp-mail.php") `
    (Join-Path $Mu "ibvp-youtube-sermons.php") `
    (Join-Path $Mu "ibvp-latest-articles.php") `
    "${Remote}:/tmp/ibvp-mu-deploy/"
scp -i $Key `
    (Join-Path $Mu "ibvp-site-header/ibvp-header.css") `
    (Join-Path $Mu "ibvp-site-header/ibvp-header.js") `
    (Join-Path $Mu "ibvp-site-header/ibvp-brizy-ui.css") `
    (Join-Path $Mu "ibvp-site-header/ibvp-contact-form.js") `
    (Join-Path $Mu "ibvp-site-header/ibvp-contact-form.css") `
    "${Remote}:/tmp/ibvp-mu-deploy/ibvp-site-header/"

ssh -i $Key $Remote "sudo cp /tmp/ibvp-mu-deploy/ibvp-site-header.php /var/www/html/wp-content/mu-plugins/ && sudo cp /tmp/ibvp-mu-deploy/ibvp-brizy-downloads.php /var/www/html/wp-content/mu-plugins/ && sudo cp /tmp/ibvp-mu-deploy/ibvp-contact-forms.php /var/www/html/wp-content/mu-plugins/ && sudo cp /tmp/ibvp-mu-deploy/ibvp-smtp-mail.php /var/www/html/wp-content/mu-plugins/ && sudo cp /tmp/ibvp-mu-deploy/ibvp-youtube-sermons.php /var/www/html/wp-content/mu-plugins/ && sudo cp /tmp/ibvp-mu-deploy/ibvp-latest-articles.php /var/www/html/wp-content/mu-plugins/ && sudo mkdir -p /var/www/html/wp-content/mu-plugins/ibvp-site-header && sudo cp /tmp/ibvp-mu-deploy/ibvp-site-header/* /var/www/html/wp-content/mu-plugins/ibvp-site-header/ && sudo chown -R www-data:www-data /var/www/html/wp-content/mu-plugins/ibvp-site-header.php /var/www/html/wp-content/mu-plugins/ibvp-brizy-downloads.php /var/www/html/wp-content/mu-plugins/ibvp-contact-forms.php /var/www/html/wp-content/mu-plugins/ibvp-smtp-mail.php /var/www/html/wp-content/mu-plugins/ibvp-youtube-sermons.php /var/www/html/wp-content/mu-plugins/ibvp-latest-articles.php /var/www/html/wp-content/mu-plugins/ibvp-site-header && rm -rf /tmp/ibvp-mu-deploy"

Write-Host "-> Configurando formularios CONTACTAR en Brizy..."
scp -i $Key (Join-Path $Root "deploy/aws/configure-ibvp-contact-forms.php") "${Remote}:/tmp/"
ssh -i $Key $Remote "sudo -u www-data php /tmp/configure-ibvp-contact-forms.php"

Write-Host "-> Activando Shortcodes Ultimate y symlinks PDF..."
scp -i $Key (Join-Path $Root "deploy/aws/activate-shortcodes.php") "${Remote}:/tmp/"
scp -i $Key (Join-Path $Root "deploy/aws/fix-pdf-symlinks.sh") "${Remote}:/tmp/"
ssh -i $Key $Remote "sudo -u www-data php /tmp/activate-shortcodes.php; sed -i 's/\r$//' /tmp/fix-pdf-symlinks.sh; bash /tmp/fix-pdf-symlinks.sh"

Write-Host "OK: mu-plugins y PDFs en http://$LabIp/"
