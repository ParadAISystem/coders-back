# ⚡ Quick Start - 3 Pasos

## 🚀 Instalación Completa en 3 Comandos

### Windows (PowerShell):

```powershell
# 1. Instalar dependencias y configurar
composer install && copy .env.example .env && php artisan key:generate

# 2. Ejecutar migraciones
php artisan migrate:fresh --seed

# 3. Iniciar servidor
php artisan serve
```

### Linux/Mac:

```bash
# 1. Instalar dependencias y configurar
composer install && cp .env.example .env && php artisan key:generate

# 2. Ejecutar migraciones
php artisan migrate:fresh --seed

# 3. Iniciar servidor
php artisan serve
```

## ✅ Verificar que Funciona

En otra terminal:

```bash
curl http://localhost:8000/api/health
```

Deberías ver:
```json
{
  "success": true,
  "message": "Health check completed",
  "data": {
    "status": "operational",
    ...
  }
}
```

## 🐳 Con Docker (Alternativa)

```bash
docker-compose up -d
docker-compose exec app composer install
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate:fresh --seed
```

Verificar:
```bash
curl http://localhost:8000/api/health
```

## ⚠️ Problemas?

1. **Redis connection error**: No es necesario para empezar. Cambia en `.env`:
   ```env
   CACHE_DRIVER=file
   SESSION_DRIVER=file
   QUEUE_CONNECTION=sync
   ```

2. **Permission errors**: 
   ```bash
   chmod -R 775 storage bootstrap/cache  # Linux/Mac
   ```

3. **Otros errores**: Consulta `TROUBLESHOOTING.md`

## 📝 Usuarios de Prueba

```
Admin:
- Email: admin@codersiacommunity.com
- Password: password

Test User:
- Email: test@codersiacommunity.com
- Password: password
```

## 🎯 Siguiente Paso

Lee `SETUP_CHECKLIST.md` para validación completa.

---

**Tiempo total**: ~5 minutos ⏱️
