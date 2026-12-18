# ---------------------------------------------------------------------------
# Restaura una copia de seguridad creada por la app (respaldo_AAAA-MM-DD_HHMMSS.zip).
# Uso:  powershell -ExecutionPolicy Bypass -File restaurar.ps1 -Archivo "C:\...\respaldos\respaldo_xxx.zip" [-RestaurarEnv]
# Antes de restaurar crea un respaldo del estado actual, por si hay que volver atrás.
# ---------------------------------------------------------------------------
param(
    [Parameter(Mandatory = $true)][string]$Archivo,
    [switch]$RestaurarEnv,
    [string]$Php = "C:\xampp\php\php.exe",
    [string]$Mysql = "C:\xampp\mysql\bin\mysql.exe"
)
$ErrorActionPreference = "Stop"
$raiz = Split-Path -Parent $MyInvocation.MyCommand.Path
if (-not (Test-Path $Archivo)) { Write-Host "No existe $Archivo" -ForegroundColor Red; exit 1 }

Push-Location $raiz
& $Php artisan respaldo:verificar $Archivo
if ($LASTEXITCODE -ne 0) { Write-Host "El respaldo no está completo: no se restaura." -ForegroundColor Red; Pop-Location; exit 1 }

$env_actual = Get-Content (Join-Path $raiz ".env")
$bd = (($env_actual | Where-Object { $_ -match '^DB_DATABASE=' }) -replace '^DB_DATABASE=', '').Trim('"')
$usr = (($env_actual | Where-Object { $_ -match '^DB_USERNAME=' }) -replace '^DB_USERNAME=', '').Trim('"')
Write-Host ""
Write-Host "Se REEMPLAZARÁ la base de datos '$bd' y los archivos de soporte por el contenido de:" -ForegroundColor Yellow
Write-Host "  $Archivo" -ForegroundColor Yellow
if ((Read-Host "Escriba RESTAURAR para continuar") -ne "RESTAURAR") { Write-Host "Cancelado."; Pop-Location; exit 0 }

Write-Host "1/4 Respaldo del estado actual..."
& $Php artisan respaldo:crear --motivo="antes de restaurar"

$tmp = Join-Path $env:TEMP ("restauracion_" + [guid]::NewGuid())
Expand-Archive -Path $Archivo -DestinationPath $tmp
Write-Host "2/4 Restaurando la base de datos..."
cmd /c "`"$Mysql`" --default-character-set=utf8mb4 -u $usr $bd < `"$tmp\base_datos.sql`""
if ($LASTEXITCODE -ne 0) { Write-Host "Falló la importación de la base." -ForegroundColor Red; Pop-Location; exit 1 }

Write-Host "3/4 Restaurando archivos de soporte..."
Copy-Item -Path (Join-Path $tmp "archivos\*") -Destination (Join-Path $raiz "storage\app\private") -Recurse -Force

if ($RestaurarEnv) {
    Write-Host "4/4 Restaurando .env (clave APP_KEY)..."
    Copy-Item (Join-Path $raiz ".env") (Join-Path $raiz (".env.antes_de_restaurar_" + (Get-Date -Format yyyyMMdd_HHmmss)))
    Copy-Item (Join-Path $tmp "configuracion\.env") (Join-Path $raiz ".env") -Force
} else { Write-Host "4/4 .env sin cambios (use -RestaurarEnv si instala en un equipo nuevo)." }

& $Php artisan optimize:clear | Out-Null
Remove-Item $tmp -Recurse -Force
Write-Host "Restauración terminada." -ForegroundColor Green
Pop-Location
