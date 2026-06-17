# Bootstrap LAMP + WordPress core + wp-content del backup local.
param(
    [string]$Region = "us-east-1",
    [string]$BackupDir = "",
    [string]$DbPass = "GerarWp_Lab_2026!"
)

$ErrorActionPreference = "Stop"
$Repo = Split-Path (Split-Path $PSScriptRoot -Parent) -Parent
$Created = Join-Path $PSScriptRoot "created"
$computePath = Join-Path $Created "compute-$Region.json"
if (-not (Test-Path $computePath)) { throw ('Falta ' + $computePath + ' - ejecute create-wordpress-lab.ps1') }
$compute = Get-Content $computePath -Raw | ConvertFrom-Json
$pem = $compute.key_pem
$ip = $compute.instance.public_ip
$user = $compute.instance.ssh_user
$siteUrl = $compute.site_url

if (-not $BackupDir) {
    $BackupDir = Join-Path $Repo "backups\2026-06-16-wordpress"
}
if (-not (Test-Path $BackupDir)) { throw ('No existe backup: ' + $BackupDir) }

$sshOpts = @("-i", $pem, "-o", "StrictHostKeyChecking=accept-new", "-o", "ConnectTimeout=30")
function Invoke-Ssh([string]$Cmd) {
    $clean = ($Cmd -replace "`r`n", "`n" -replace "`r", "")
    $null = & ssh @sshOpts "${user}@${ip}" $clean 2>&1
    if ($LASTEXITCODE -ne 0) { throw ('SSH fallo: ' + $clean) }
}
function Send-Scp([string]$Local, [string]$Remote) {
    & scp @sshOpts $Local "${user}@${ip}:${Remote}"
    if ($LASTEXITCODE -ne 0) { throw ('SCP fallo -> ' + $Remote) }
}

Write-Host ('=== Esperar SSH en ' + $ip + ' ===')
for ($i = 0; $i -lt 36; $i++) {
    $null = & ssh @sshOpts -o ConnectTimeout=5 "${user}@${ip}" "echo ok" 2>&1
    if ($LASTEXITCODE -eq 0) { break }
    Start-Sleep -Seconds 10
}
if ($LASTEXITCODE -ne 0) { throw ('No hubo SSH en ' + $ip) }

Write-Host "=== Bootstrap LAMP ==="
$boot = Join-Path $PSScriptRoot "bootstrap-lamp-wordpress.sh"
Send-Scp $boot "/tmp/bootstrap-lamp.sh"
$bootCmd = 'sed -i ''s/\r$//'' /tmp/bootstrap-lamp.sh; sudo GERAR_DB_PASS=''' + $DbPass + ''' GERAR_SITE_URL=''' + $siteUrl + ''' bash /tmp/bootstrap-lamp.sh'
Invoke-Ssh $bootCmd

Write-Host "=== Subir wp-content del backup ==="
$contentArchive = Join-Path $env:TEMP "gerar-wp-content.tar.gz"
$wpContent = Join-Path $BackupDir "wp-content"
if (-not (Test-Path $wpContent)) { throw "Falta wp-content en backup" }
if (Test-Path $contentArchive) { Remove-Item $contentArchive -Force }
tar -czf $contentArchive -C $BackupDir "wp-content"
Send-Scp $contentArchive "/tmp/gerar-wp-content.tar.gz"

$hasCore = (Test-Path (Join-Path $BackupDir "wp-includes"))
if ($hasCore) {
    Write-Host "=== Backup completo: subir todo public_html ==="
    $fullArchive = Join-Path $env:TEMP "gerar-wp-full.tar.gz"
    if (Test-Path $fullArchive) { Remove-Item $fullArchive -Force }
    tar -czf $fullArchive -C $BackupDir .
    Send-Scp $fullArchive "/tmp/gerar-wp-full.tar.gz"
    Invoke-Ssh 'sudo rm -rf /var/www/html/*; sudo tar -xzf /tmp/gerar-wp-full.tar.gz -C /var/www/html'
} else {
    Write-Host "=== Backup parcial: WordPress.org latest + wp-content ==="
    $partialCmd = @'
set -e
cd /tmp
curl -fsSL -o latest.tar.gz https://wordpress.org/latest.tar.gz
sudo rm -rf /var/www/html/*
sudo tar -xzf latest.tar.gz -C /var/www/html --strip-components=1
sudo tar -xzf /tmp/gerar-wp-content.tar.gz -C /var/www/html
'@
    Invoke-Ssh $partialCmd
}

$permCmd = 'sudo chown -R www-data:www-data /var/www/html; sudo find /var/www/html -type d -exec chmod 755 {} +; sudo find /var/www/html -type f -exec chmod 644 {} +'
Invoke-Ssh $permCmd

Write-Host "=== wp-config.php ==="
$wpCfg = @'
<?php
define('DB_NAME', 'gerar_wp');
define('DB_USER', 'gerar_wp');
define('DB_PASSWORD', 'DBPASS_PLACEHOLDER');
define('DB_HOST', 'localhost');
define('DB_CHARSET', 'utf8mb4');
define('DB_COLLATE', '');
$table_prefix = 'ibv_';
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
define('WP_HOME', 'SITEURL_PLACEHOLDER');
define('WP_SITEURL', 'SITEURL_PLACEHOLDER');
if (!defined('ABSPATH')) { define('ABSPATH', __DIR__ . '/'); }
require_once ABSPATH . 'wp-settings.php';
'@ -replace 'DBPASS_PLACEHOLDER', $DbPass -replace 'SITEURL_PLACEHOLDER', $siteUrl

$wpLocal = Join-Path $env:TEMP "wp-config-gerar.php"
[System.IO.File]::WriteAllText($wpLocal, $wpCfg, (New-Object System.Text.UTF8Encoding $false))
Send-Scp $wpLocal "/tmp/wp-config.php"
Invoke-Ssh 'sudo mv /tmp/wp-config.php /var/www/html/wp-config.php; sudo chown www-data:www-data /var/www/html/wp-config.php; sudo chmod 640 /var/www/html/wp-config.php'

Write-Host "=== Permalinks (.htaccess) ==="
$htaccess = @'
# BEGIN WordPress
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]
RewriteBase /
RewriteRule ^index\.php$ - [L]
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule . /index.php [L]
</IfModule>
# END WordPress
'@
$htaLocal = Join-Path $env:TEMP "htaccess-gerar"
[System.IO.File]::WriteAllText($htaLocal, $htaccess.Replace("`r`n", "`n"))
Send-Scp $htaLocal "/tmp/lab.htaccess"
Invoke-Ssh 'sudo mv /tmp/lab.htaccess /var/www/html/.htaccess; sudo chown www-data:www-data /var/www/html/.htaccess; sudo sed -i "s/AllowOverride None/AllowOverride All/" /etc/apache2/apache2.conf; sudo systemctl reload apache2'

Write-Host ""
Write-Host ('Lab URL:  ' + $siteUrl)
Write-Host ('SSH:      ssh -i "' + $pem + '" ' + $user + '@' + $ip)
Write-Host "Siguiente: importar dump MySQL (phpMyAdmin HostGator -> gerar_wp)"
Write-Host "Listo."
