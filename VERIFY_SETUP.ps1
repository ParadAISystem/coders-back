# Script de verificación del setup - Backend
# Ejecutar: .\VERIFY_SETUP.ps1

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Verificación de Setup - Backend" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$errors = 0
$warnings = 0

# Verificar PHP
Write-Host "[CHECK] PHP instalado..." -NoNewline
try {
    $phpVersion = php --version 2>&1 | Select-String -Pattern "PHP (\d+\.\d+)" | ForEach-Object { $_.Matches.Groups[1].Value }
    if ($phpVersion -ge "8.1") {
        Write-Host " OK (v$phpVersion)" -ForegroundColor Green
    } else {
        Write-Host " ERROR (requiere >= 8.1, encontrado $phpVersion)" -ForegroundColor Red
        $errors++
    }
} catch {
    Write-Host " ERROR (PHP no encontrado)" -ForegroundColor Red
    $errors++
}

# Verificar Composer
Write-Host "[CHECK] Composer instalado..." -NoNewline
try {
    $composerVersion = composer --version 2>&1 | Select-String -Pattern "(\d+\.\d+\.\d+)" | ForEach-Object { $_.Matches.Groups[1].Value }
    Write-Host " OK (v$composerVersion)" -ForegroundColor Green
} catch {
    Write-Host " ERROR (Composer no encontrado)" -ForegroundColor Red
    $errors++
}

# Verificar archivos críticos
Write-Host ""
Write-Host "[CHECK] Archivos críticos..." -ForegroundColor Yellow

$criticalFiles = @(
    "composer.json",
    ".env.example",
    "bootstrap/app.php",
    "public/index.php",
    "routes/api.php",
    "app/Exceptions/Handler.php",
    "app/Helpers/ResponseHelper.php",
    "app/Http/Controllers/Api/HealthController.php",
    "config/app.php",
    "config/database.php",
    "config/cors.php"
)

foreach ($file in $criticalFiles) {
    Write-Host "  - $file..." -NoNewline
    if (Test-Path $file) {
        Write-Host " OK" -ForegroundColor Green
    } else {
        Write-Host " FALTA" -ForegroundColor Red
        $errors++
    }
}

# Verificar vendor
Write-Host ""
Write-Host "[CHECK] Dependencias instaladas..." -NoNewline
if (Test-Path "vendor") {
    Write-Host " OK" -ForegroundColor Green
} else {
    Write-Host " WARNING (ejecutar: composer install)" -ForegroundColor Yellow
    $warnings++
}

# Verificar .env
Write-Host "[CHECK] Archivo .env..." -NoNewline
if (Test-Path ".env") {
    Write-Host " OK" -ForegroundColor Green
} else {
    Write-Host " WARNING (copiar .env.example a .env)" -ForegroundColor Yellow
    $warnings++
}

# Verificar DB
Write-Host "[CHECK] Base de datos..." -NoNewline
if (Test-Path "database/database.sqlite") {
    Write-Host " OK" -ForegroundColor Green
} else {
    Write-Host " WARNING (crear: touch database/database.sqlite)" -ForegroundColor Yellow
    $warnings++
}

# Verificar storage permissions (solo check de existencia en Windows)
Write-Host "[CHECK] Directorios storage..." -NoNewline
if ((Test-Path "storage/logs") -and (Test-Path "storage/framework")) {
    Write-Host " OK" -ForegroundColor Green
} else {
    Write-Host " WARNING (verificar estructura de storage/)" -ForegroundColor Yellow
    $warnings++
}

# Resumen
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  RESUMEN" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan

if ($errors -eq 0 -and $warnings -eq 0) {
    Write-Host "TODO OK! El setup está completo." -ForegroundColor Green
} elseif ($errors -eq 0) {
    Write-Host "Setup funcional con $warnings advertencias." -ForegroundColor Yellow
    Write-Host ""
    Write-Host "Pasos sugeridos:" -ForegroundColor Yellow
    if (-not (Test-Path "vendor")) {
        Write-Host "  1. composer install" -ForegroundColor White
    }
    if (-not (Test-Path ".env")) {
        Write-Host "  2. copy .env.example .env" -ForegroundColor White
        Write-Host "  3. php artisan key:generate" -ForegroundColor White
    }
    if (-not (Test-Path "database/database.sqlite")) {
        Write-Host "  4. New-Item -ItemType File database/database.sqlite" -ForegroundColor White
        Write-Host "  5. php artisan migrate --seed" -ForegroundColor White
    }
} else {
    Write-Host "ERRORES ENCONTRADOS: $errors" -ForegroundColor Red
    Write-Host "ADVERTENCIAS: $warnings" -ForegroundColor Yellow
    Write-Host ""
    Write-Host "Revisar los errores marcados arriba." -ForegroundColor Red
}

Write-Host ""
Write-Host "Para más detalles, consulta: SETUP_CHECKLIST.md" -ForegroundColor Cyan
Write-Host ""
