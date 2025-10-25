# 🚀 Guía de Instalación Rápida

> **⚠️ IMPORTANTE**: Si PHP o Composer no están instalados en tu sistema, primero sigue la guía: [`INSTALL_WINDOWS.md`](INSTALL_WINDOWS.md)

## ⚡ Setup en 5 minutos

**Pre-requisito**: PHP 8.1+ y Composer instalados

### Opción 1: Docker (Más Rápido)

```bash
# 1. Clonar y navegar
cd backend

# 2. Setup automático
make docker-up
docker-compose exec app composer install
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate --seed

# 3. Verificar
make health
# o
curl http://localhost:8000/api/health
```

✅ **Listo!** API corriendo en `http://localhost:8000`

### Opción 2: Local (Sin Docker)

```bash
# 1. Verificar requisitos
php --version  # >= 8.1
composer --version  # >= 2.0

# 2. Setup automático
make install

# 3. Iniciar Redis (en otra terminal)
redis-server

# 4. Iniciar servidor
make dev

# 5. Verificar
make health
```

✅ **Listo!** API corriendo en `http://localhost:8000`

## 🧪 Verificación Rápida

```bash
# Health check
curl http://localhost:8000/api/health

# Respuesta esperada:
# {
#   "success": true,
#   "message": "Health check completed",
#   "data": {
#     "status": "operational",
#     "services": {
#       "database": { "status": "healthy" },
#       "redis": { "status": "healthy" }
#     }
#   }
# }

# Ejecutar tests
make test

# Todos deben pasar ✓
```

## 📚 Siguiente Paso

Lee `SETUP_CHECKLIST.md` para validación completa y `CONTRIBUTING.md` para empezar a desarrollar.

## ❓ Problemas?

### Redis no conecta
```bash
# Verificar que está corriendo
redis-cli ping
# Debe responder: PONG
```

### Database error
```bash
# Recrear DB
make fresh
```

### Tests fallan
```bash
make clean
make test
```

### Permisos denegados
```bash
chmod -R 775 storage bootstrap/cache
```
