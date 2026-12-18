# ---------------------------------------------------------------------------
# Gestión de la Investigación Doctoral EVN - inicia el sistema en modo local (XAMPP), con OPcache solo para este proceso.
# Uso:  powershell -ExecutionPolicy Bypass -File iniciar_servidor.ps1 [-Puerto 8030]
# Luego abra http://127.0.0.1:8030  (en Windows use 127.0.0.1 en lugar de "localhost")
# ---------------------------------------------------------------------------
param(
    [int]$Puerto = 8030,
    [string]$Php = "C:\xampp\php\php.exe",
    [string]$Anfitrion = "127.0.0.1"
)

if (-not (Get-Process mysqld -ErrorAction SilentlyContinue)) {
    Start-Process "C:\xampp\mysql\bin\mysqld.exe" -ArgumentList '--defaults-file=C:\xampp\mysql\bin\my.ini', '--standalone' -WindowStyle Hidden
    Start-Sleep -Seconds 3
}

$raiz = Split-Path -Parent $MyInvocation.MyCommand.Path

# Copia de seguridad diaria: la primera vez que se inicia la app cada día
Push-Location $raiz
& $Php artisan respaldo:crear --si-no-hay-hoy --motivo="automático diario"
if ($LASTEXITCODE -ne 0) { Write-Host "ATENCIÓN: no se pudo crear el respaldo de hoy. Revise la pantalla Respaldos en la app." -ForegroundColor Yellow }
Pop-Location
$router = Join-Path $raiz "vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php"
Set-Location (Join-Path $raiz "public")
Write-Host "Gestión de la Investigación Doctoral EVN  ->  http://${Anfitrion}:${Puerto}" -ForegroundColor Cyan
& $Php -d zend_extension=opcache -d opcache.enable=1 -d opcache.enable_cli=1 -d opcache.memory_consumption=128 `
    -d opcache.validate_timestamps=1 -d opcache.revalidate_freq=0 -d memory_limit=512M `
    -S "${Anfitrion}:${Puerto}" $router
