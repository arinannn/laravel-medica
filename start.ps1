$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot
$php = (Get-Command php -ErrorAction SilentlyContinue).Source
if (-not $php) { throw 'Установите PHP 8.4.1 или новее.' }
$extensionPath = Join-Path (Split-Path $php) 'ext'
$ini = Join-Path $env:TEMP 'medic-local-php.ini'
@("extension_dir=`"$extensionPath`"",'extension=openssl','extension=curl','extension=fileinfo','extension=mbstring','extension=pdo_sqlite','extension=sqlite3','date.timezone=Asia/Yekaterinburg') | Set-Content $ini
Write-Host 'MedLine: http://localhost:8001 — Ctrl+C для остановки'
Push-Location public
try { & $php -c $ini -S 127.0.0.1:8001 (Join-Path $PSScriptRoot 'vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php') } finally { Pop-Location }
