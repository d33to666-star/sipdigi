#!/usr/bin/env pwsh
function Test-IsAdmin {
    $current = New-Object Security.Principal.WindowsPrincipal([Security.Principal.WindowsIdentity]::GetCurrent())
    return $current.IsInRole([Security.Principal.WindowsBuiltInRole]::Administrator)
}

if (-not (Test-IsAdmin)) {
    Write-Host "This script must be run as Administrator. Please re-run PowerShell as Administrator." -ForegroundColor Yellow
    exit 2
}

$projectRoot = Split-Path -Parent $MyInvocation.MyCommand.Definition
$httpdVhosts = "C:\xampp\apache\conf\extra\httpd-vhosts.conf"
$hostsFile = "$env:windir\System32\drivers\etc\hosts"
$backupDir = Join-Path $projectRoot "vhost_backups"
New-Item -Path $backupDir -ItemType Directory -Force | Out-Null
$timestamp = Get-Date -Format "yyyyMMddHHmmss"

if (Test-Path $httpdVhosts) {
    Copy-Item -Path $httpdVhosts -Destination (Join-Path $backupDir ("httpd-vhosts.conf.bak.$timestamp")) -Force
} else {
    Write-Host "Apache vhosts file not found at $httpdVhosts" -ForegroundColor Red
}

if (Test-Path $hostsFile) {
    Copy-Item -Path $hostsFile -Destination (Join-Path $backupDir ("hosts.bak.$timestamp")) -Force
} else {
    Write-Host "Hosts file not found at $hostsFile" -ForegroundColor Red
}

$vhostBlock = @'
<VirtualHost *:80>
    ServerName sipdigi.local
    ServerAlias www.sipdigi.local
    DocumentRoot "C:/xampp/htdocs/sipdigi/sipdigi/public"
    <Directory "C:/xampp/htdocs/sipdigi/sipdigi/public">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    ErrorLog "logs/sipdigi-error.log"
    CustomLog "logs/sipdigi-access.log" common
</VirtualHost>
'@

try {
    $httpdContent = Get-Content -Path $httpdVhosts -Raw -ErrorAction Stop
    if ($httpdContent -notmatch "sipdigi.local") {
        Add-Content -Path $httpdVhosts -Value "`r`n# --- SIPDigi vhost ---`r`n$vhostBlock"
        Write-Host "Appended SIPDigi vhost to $httpdVhosts"
    } else {
        Write-Host "SIPDigi vhost already exists in $httpdVhosts"
    }
} catch {
    Write-Host ("Unable to read/write {0}: {1}" -f $httpdVhosts, $_) -ForegroundColor Red
}

try {
    $hostsContent = Get-Content -Path $hostsFile -Raw -ErrorAction Stop
    if ($hostsContent -notmatch "sipdigi.local") {
        Add-Content -Path $hostsFile -Value "`r`n127.0.0.1    sipdigi.local"
        Write-Host "Added hosts entry for sipdigi.local"
    } else {
        Write-Host "Hosts already contains sipdigi.local"
    }
} catch {
    Write-Host ("Unable to read/write hosts file {0}: {1}" -f $hostsFile, $_) -ForegroundColor Red
}

Write-Host "Backups saved to: $backupDir"
Write-Host "Please restart Apache via XAMPP Control Panel to apply changes." -ForegroundColor Green
exit 0
