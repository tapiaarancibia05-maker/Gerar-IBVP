param(
    [Parameter(Mandatory = $true)]
    [string]$AppPassword,
    [string]$SmtpUser = "tapia.arancibia05@gmail.com",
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

Write-Host "-> Subiendo ibvp-smtp-mail.php..."
scp -i $Key (Join-Path $Mu "ibvp-smtp-mail.php") "${Remote}:/tmp/"
ssh -i $Key $Remote "sudo cp /tmp/ibvp-smtp-mail.php /var/www/html/wp-content/mu-plugins/ && sudo chown www-data:www-data /var/www/html/wp-content/mu-plugins/ibvp-smtp-mail.php"

Write-Host "-> Configurando Gmail SMTP..."
scp -i $Key (Join-Path $Root "deploy/aws/configure-ibvp-smtp.php") "${Remote}:/tmp/"
$escaped = $AppPassword.Replace("'", "''")
ssh -i $Key $Remote "sudo php /tmp/configure-ibvp-smtp.php '$escaped' '$SmtpUser'"

Write-Host "-> Probando wp_mail..."
scp -i $Key (Join-Path $Root "deploy/aws/test-wp-mail.php") "${Remote}:/tmp/"
ssh -i $Key $Remote "sudo -u www-data php /tmp/test-wp-mail.php $SmtpUser"

Write-Host "OK: SMTP configurado en http://$LabIp/"
