#!/bin/bash
# Script de verificación del setup - Backend
# Ejecutar: chmod +x verify_setup.sh && ./verify_setup.sh

echo "========================================"
echo "  Verificación de Setup - Backend"
echo "========================================"
echo ""

ERRORS=0
WARNINGS=0

# Colores
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
CYAN='\033[0;36m'
NC='\033[0m' # No Color

# Verificar PHP
echo -n "[CHECK] PHP instalado..."
if command -v php &> /dev/null; then
    PHP_VERSION=$(php -r "echo PHP_VERSION;" 2>/dev/null)
    echo -e " ${GREEN}OK${NC} (v$PHP_VERSION)"
else
    echo -e " ${RED}ERROR${NC} (PHP no encontrado)"
    ((ERRORS++))
fi

# Verificar Composer
echo -n "[CHECK] Composer instalado..."
if command -v composer &> /dev/null; then
    COMPOSER_VERSION=$(composer --version 2>/dev/null | grep -oP '\d+\.\d+\.\d+' | head -1)
    echo -e " ${GREEN}OK${NC} (v$COMPOSER_VERSION)"
else
    echo -e " ${RED}ERROR${NC} (Composer no encontrado)"
    ((ERRORS++))
fi

# Verificar archivos críticos
echo ""
echo -e "${YELLOW}[CHECK] Archivos críticos...${NC}"

CRITICAL_FILES=(
    "composer.json"
    ".env.example"
    "bootstrap/app.php"
    "public/index.php"
    "routes/api.php"
    "app/Exceptions/Handler.php"
    "app/Helpers/ResponseHelper.php"
    "app/Http/Controllers/Api/HealthController.php"
    "config/app.php"
    "config/database.php"
    "config/cors.php"
)

for file in "${CRITICAL_FILES[@]}"; do
    echo -n "  - $file..."
    if [ -f "$file" ]; then
        echo -e " ${GREEN}OK${NC}"
    else
        echo -e " ${RED}FALTA${NC}"
        ((ERRORS++))
    fi
done

# Verificar vendor
echo ""
echo -n "[CHECK] Dependencias instaladas..."
if [ -d "vendor" ]; then
    echo -e " ${GREEN}OK${NC}"
else
    echo -e " ${YELLOW}WARNING${NC} (ejecutar: composer install)"
    ((WARNINGS++))
fi

# Verificar .env
echo -n "[CHECK] Archivo .env..."
if [ -f ".env" ]; then
    echo -e " ${GREEN}OK${NC}"
else
    echo -e " ${YELLOW}WARNING${NC} (copiar: cp .env.example .env)"
    ((WARNINGS++))
fi

# Verificar DB
echo -n "[CHECK] Base de datos..."
if [ -f "database/database.sqlite" ]; then
    echo -e " ${GREEN}OK${NC}"
else
    echo -e " ${YELLOW}WARNING${NC} (crear: touch database/database.sqlite)"
    ((WARNINGS++))
fi

# Verificar storage permissions
echo -n "[CHECK] Permisos de storage..."
if [ -w "storage" ] && [ -w "bootstrap/cache" ]; then
    echo -e " ${GREEN}OK${NC}"
else
    echo -e " ${YELLOW}WARNING${NC} (ejecutar: chmod -R 775 storage bootstrap/cache)"
    ((WARNINGS++))
fi

# Resumen
echo ""
echo "========================================"
echo "  RESUMEN"
echo "========================================"

if [ $ERRORS -eq 0 ] && [ $WARNINGS -eq 0 ]; then
    echo -e "${GREEN}TODO OK! El setup está completo.${NC}"
elif [ $ERRORS -eq 0 ]; then
    echo -e "${YELLOW}Setup funcional con $WARNINGS advertencias.${NC}"
    echo ""
    echo -e "${YELLOW}Pasos sugeridos:${NC}"
    if [ ! -d "vendor" ]; then
        echo "  1. composer install"
    fi
    if [ ! -f ".env" ]; then
        echo "  2. cp .env.example .env"
        echo "  3. php artisan key:generate"
    fi
    if [ ! -f "database/database.sqlite" ]; then
        echo "  4. touch database/database.sqlite"
        echo "  5. php artisan migrate --seed"
    fi
else
    echo -e "${RED}ERRORES ENCONTRADOS: $ERRORS${NC}"
    echo -e "${YELLOW}ADVERTENCIAS: $WARNINGS${NC}"
    echo ""
    echo -e "${RED}Revisar los errores marcados arriba.${NC}"
fi

echo ""
echo -e "${CYAN}Para más detalles, consulta: SETUP_CHECKLIST.md${NC}"
echo ""
