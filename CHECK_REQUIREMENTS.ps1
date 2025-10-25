# Script para verificar pre-requisitos en Windows
# Ejecutar: .\CHECK_REQUIREMENTS.ps1

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Verificando Pre-requisitos" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$allOk = $true

# Verificar PHP
Write-Host "[1/3] Verificando PHP..." -NoNewline
try {
    $phpVersion = php --version 2>&1 | Select-String -Pattern "PHP (\d+\.\d+)" | ForEach-Object { $_.Matches.Groups[1].Value }
    if ($phpVersion -ge "8.1") {
        Write-Host " OK (v$phpVersion)" -ForegroundColor Green
        
        # Verificar extensiones
        Write-Host "      Verificando extensiones PHP..." -ForegroundColor Gray
        $extensions = @("curl", "fileinfo", "mbstring", "openssl", "pdo_sqlite")
        $phpModules = php -m
        
        foreach ($ext in $extensions) {
            if ($phpModules -match $ext) {
                Write-Host "      ✓ $ext" -ForegroundColor Green
            } else {
                Write-Host "      ✗ $ext (FALTA)" -ForegroundColor Red
                $allOk = $false
            }
        }
    } else {
        Write-Host " ERROR (requiere >= 8.1, encontrado $phpVersion)" -ForegroundColor Red
        $allOk = $false
    }
} catch {
    Write-Host " ERROR (PHP no instalado)" -ForegroundColor Red
    Write-Host ""
    Write-Host "  → Instalar PHP siguiendo: INSTALL_WINDOWS.md" -ForegroundColor Yellow
    $allOk = $false
}

Write-Host ""

# Verificar Composer
Write-Host "[2/3] Verificando Composer..." -NoNewline
try {
    $composerVersion = composer --version 2>&1 | Select-String -Pattern "(\d+\.\d+\.\d+)" | ForEach-Object { $_.Matches.Groups[1].Value }
    if ($composerVersion) {
        Write-Host " OK (v$composerVersion)" -ForegroundColor Green
    } else {
        Write-Host " ERROR" -ForegroundColor Red
        $allOk = $false
    }
} catch {
    Write-Host " ERROR (Composer no instalado)" -ForegroundColor Red
    Write-Host ""
    Write-Host "  → Instalar Composer siguiendo: INSTALL_WINDOWS.md" -ForegroundColor Yellow
    $allOk = $false
}

Write-Host ""

# Verificar Redis (opcional)
Write-Host "[3/3] Verificando Redis (opcional)..." -NoNewline
try {
    $redisProcess = Get-Process redis-server -ErrorAction SilentlyContinue
    if ($redisProcess) {
        Write-Host " OK (corriendo)" -ForegroundColor Green
    } else {
        Write-Host " NO ENCONTRADO (opcional)" -ForegroundColor Yellow
        Write-Host "      → Puedes usar file cache en .env" -ForegroundColor Gray
    }
} catch {
    Write-Host " NO ENCONTRADO (opcional)" -ForegroundColor Yellow
    Write-Host "      → Puedes usar file cache en .env" -ForegroundColor Gray
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan

if ($allOk) {
    Write-Host "  ✅ TODO LISTO PARA INSTALAR" -ForegroundColor Green
    Write-Host "========================================" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "Siguiente paso:" -ForegroundColor Cyan
    Write-Host "  composer install" -ForegroundColor White
    Write-Host ""
} else {
    Write-Host "  ❌ FALTAN PRE-REQUISITOS" -ForegroundColor Red
    Write-Host "========================================" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "Por favor instalar lo faltante siguiendo:" -ForegroundColor Yellow
    Write-Host "  INSTALL_WINDOWS.md" -ForegroundColor White
    Write-Host ""
}
