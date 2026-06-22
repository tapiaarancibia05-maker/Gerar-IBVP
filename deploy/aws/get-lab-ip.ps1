# Devuelve la IP pública actual del lab (archivo LAB_IP o consulta AWS).
param(
    [switch]$Url
)

$ErrorActionPreference = "Stop"
$Root = Split-Path $PSScriptRoot -Parent | Split-Path -Parent
$LabIpFile = Join-Path $PSScriptRoot "LAB_IP"

$ip = $null
if (Test-Path $LabIpFile) {
    $ip = (Get-Content $LabIpFile -Raw).Trim()
}

if (-not $ip -or $ip -notmatch '^\d+\.\d+\.\d+\.\d+$') {
    $json = aws ec2 describe-instances `
        --instance-ids i-0bc088849c36284cf `
        --profile cristian `
        --region us-east-1 `
        --query "Reservations[0].Instances[0].PublicIpAddress" `
        --output text 2>$null
    if ($json -and $json -ne "None") {
        $ip = $json.Trim()
        Set-Content -Path $LabIpFile -Value $ip -NoNewline -Encoding ASCII
    }
}

if (-not $ip) {
    throw "No se pudo obtener LAB_IP. Edite deploy/aws/LAB_IP"
}

if ($Url) {
    Write-Output "http://$ip"
} else {
    Write-Output $ip
}
