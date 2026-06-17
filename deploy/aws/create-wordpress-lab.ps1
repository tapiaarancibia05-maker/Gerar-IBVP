# Crea EC2 + EIP + SG para laboratorio WordPress IBVP (Gerar).
param(
    [string]$Profile = "cristian",
    [string]$Region = "us-east-1",
    [string]$KeyName = "gerar-ibvp-lab",
    [string]$InstanceType = "t3.small"
)

$ErrorActionPreference = "Stop"
$Root = Split-Path $PSScriptRoot -Parent | Split-Path -Parent
$Created = Join-Path $PSScriptRoot "created"
New-Item -ItemType Directory -Force -Path $Created | Out-Null

function AwsJson([string[]]$cmd) {
    $raw = & aws @cmd --profile $Profile --region $Region --output json 2>&1
    if ($LASTEXITCODE -ne 0) { throw ($raw -join "`n") }
    if ([string]::IsNullOrWhiteSpace($raw)) { return $null }
    return $raw | ConvertFrom-Json
}

Write-Host "=== Gerar IBVP - laboratorio WordPress AWS ==="
Write-Host "Profile: $Profile  Region: $Region"

$vpcId = (AwsJson @("ec2", "describe-vpcs", "--filters", "Name=isDefault,Values=true", "--query", "Vpcs[0].VpcId", "--output", "text")).Trim()
$subnetId = (AwsJson @("ec2", "describe-subnets", "--filters", "Name=default-for-az,Values=true", "--query", "Subnets[0].SubnetId", "--output", "text")).Trim()
Write-Host "VPC default: $vpcId  Subnet: $subnetId"

$sgName = "gerar-ibvp-wp-lab"
$sgDesc = "Gerar IBVP WordPress lab HTTP SSH"
$existingSg = AwsJson @("ec2", "describe-security-groups", "--filters", "Name=group-name,Values=$sgName", "--query", "SecurityGroups[0].GroupId", "--output", "text")
if ($existingSg -and $existingSg -ne "None") {
    $sgId = $existingSg.Trim()
    Write-Host "SG exists: $sgId"
} else {
    $sg = AwsJson @("ec2", "create-security-group", "--group-name", $sgName, "--description", $sgDesc, "--vpc-id", $vpcId)
    $sgId = $sg.GroupId
    foreach ($perm in @(
        @{ Ip = "0.0.0.0/0"; Port = 22 },
        @{ Ip = "0.0.0.0/0"; Port = 80 },
        @{ Ip = "0.0.0.0/0"; Port = 443 }
    )) {
        AwsJson @(
            "ec2", "authorize-security-group-ingress",
            "--group-id", $sgId,
            "--protocol", "tcp",
            "--port", "$($perm.Port)",
            "--cidr", $perm.Ip
        ) | Out-Null
    }
    Write-Host "SG created: $sgId"
}

$pemPath = Join-Path $Created "$KeyName.pem"
if (-not (Test-Path $pemPath)) {
    $kp = (AwsJson @("ec2", "create-key-pair", "--key-name", $KeyName, "--key-type", "rsa")).KeyMaterial
    Set-Content -Path $pemPath -Value $kp -Encoding ascii -NoNewline
    Write-Host "Key pair: $pemPath"
} else {
    Write-Host "PEM exists: $pemPath"
}

$qUbuntu = 'sort_by(Images,&CreationDate)[-1].ImageId'
$ami = (AwsJson @(
    "ec2", "describe-images", "--owners", "099720109477",
    "--filters", "Name=name,Values=ubuntu/images/hvm-ssd-gp3/ubuntu-noble-24.04-amd64-server-*", "Name=state,Values=available",
    "--query", $qUbuntu, "--output", "text"
)).Trim()

$tagName = "gerar-ibvp-wp-lab"
$desc = AwsJson @("ec2", "describe-instances",
    "--filters", "Name=tag:Name,Values=$tagName", "Name=instance-state-name,Values=pending,running,stopping,stopped")
if ($desc.Reservations.Count -gt 0) {
    $iid = $desc.Reservations[0].Instances[0].InstanceId
    Write-Host "EC2 exists: $iid"
} else {
    $tagSpec = 'ResourceType=instance,Tags=[{Key=Name,Value=gerar-ibvp-wp-lab},{Key=Project,Value=Gerar-IBVP}]'
    $run = AwsJson @(
        "ec2", "run-instances",
        "--image-id", $ami,
        "--instance-type", $InstanceType,
        "--key-name", $KeyName,
        "--subnet-id", $subnetId,
        "--security-group-ids", $sgId,
        "--block-device-mappings", 'DeviceName=/dev/sda1,Ebs={VolumeSize=30,VolumeType=gp3,DeleteOnTermination=true}',
        "--tag-specifications", $tagSpec,
        "--count", "1"
    )
    $iid = $run.Instances[0].InstanceId
    Write-Host "Launched: $iid"
    & aws ec2 wait instance-running --instance-ids $iid --profile $Profile --region $Region
}

$inst = (AwsJson @("ec2", "describe-instances", "--instance-ids", $iid)).Reservations[0].Instances[0]
$eip = $inst.PublicIpAddress
if (-not $eip) {
    $alloc = (AwsJson @("ec2", "allocate-address", "--domain", "vpc")).AllocationId
    AwsJson @("ec2", "associate-address", "--instance-id", $iid, "--allocation-id", $alloc) | Out-Null
    $inst = (AwsJson @("ec2", "describe-instances", "--instance-ids", $iid)).Reservations[0].Instances[0]
    $eip = $inst.PublicIpAddress
}

$compute = @{
    key_name   = $KeyName
    region     = $Region
    profile    = $Profile
    vpc_id     = $vpcId
    subnet_id  = $subnetId
    sg_id      = $sgId
    instance   = @{
        name       = $tagName
        instance_id = $iid
        public_ip  = $eip
        private_ip = $inst.PrivateIpAddress
        ssh_user   = "ubuntu"
    }
    site_url   = "http://$eip"
    db_name    = "gerar_wp"
    db_user    = "gerar_wp"
    created_at = (Get-Date).ToString("o")
    key_pem    = $pemPath
}
$outPath = Join-Path $Created "compute-$Region.json"
$compute | ConvertTo-Json -Depth 5 | Set-Content -Path $outPath -Encoding utf8

Write-Host ""
Write-Host "Listo:"
Write-Host ('  EC2:      ' + $iid)
Write-Host ('  URL lab:  http://' + $eip)
Write-Host ('  SSH:      ssh -i "' + $pemPath + '" ubuntu@' + $eip)
Write-Host ('  Metadata: ' + $outPath)
