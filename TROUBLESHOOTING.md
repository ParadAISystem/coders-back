# 🔧 Guía de Resolución de Problemas

## 🚀 Verificación Rápida

Antes de buscar problemas específicos, ejecuta el script de verificación:

**Windows (PowerShell):**
```powershell
.\VERIFY_SETUP.ps1
```

**Linux/Mac:**
```bash
chmod +x verify_setup.sh
./verify_setup.sh
```

---

## 📋 Problemas Comunes y Soluciones

### 1. "Class not found" o "Class does not exist"

**Causa**: El autoloader de Composer no tiene las clases registradas.

**Solución**:
```bash
composer dump-autoload
```

Si persiste:
```bash
composer install
php artisan config:clear
php artisan cache:clear
```

---

### 2. "Permission denied" en storage/ o bootstrap/cache/

**Causa**: Permisos incorrectos en carpetas de escritura.

**Solución Linux/Mac**:
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

**Solución Windows**:
- Click derecho en carpetas → Propiedades → Seguridad
- Dar permisos de "Modificar" al usuario actual

---

### 3. "Database connection refused" o "SQLSTATE[HY000]"

**Causa**: MySQL no está corriendo o las credenciales en .env son incorrectas.

**Solución**:
```bash
# Verificar que MySQL esté corriendo
# En Linux/Mac:
sudo systemctl status mysql

# En Windows, verificar el servicio MySQL en Services

# Verificar credenciales en .env:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=coders_ia
DB_USERNAME=root
DB_PASSWORD=

# Crear la base de datos si no existe
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS coders_ia;"

# Ejecutar migraciones
php artisan migrate --seed
```

---

### 4. "Connection refused" con Redis

**Causa**: Redis no está corriendo.

**Solución Linux/Mac**:
```bash
# Verificar si está corriendo
redis-cli ping

# Debería responder: PONG
# Si no, iniciar Redis
redis-server
```

**Solución Windows**:
```bash
# Con Docker
docker-compose up -d redis

# O instalar Redis for Windows
# https://github.com/microsoftarchive/redis/releases
```

**Alternativa temporal** (cambiar en `.env`):
```env
CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
```

---

### 5. Tests fallan con errores de configuración

**Causa**: Cache de configuración desactualizado.

**Solución**:
```bash
php artisan config:clear
php artisan cache:clear
php artisan test
```

---

### 6. "419 Page Expired" o CSRF token errors

**Causa**: Configuración de sesión incorrecta (para API no debería pasar).

**Solución**:
Verificar que las rutas API no tengan middleware `web`:

```php
// routes/api.php debe tener:
Route::prefix('v1')->group(function () {
    // Rutas sin middleware web
});
```

---

### 7. CORS errors desde el frontend

**Causa**: Configuración CORS incorrecta.

**Solución**:

En `.env`:
```env
CORS_ALLOWED_ORIGINS=http://localhost:3000
CORS_SUPPORTS_CREDENTIALS=true
```

Si necesitas múltiples orígenes (desarrollo):
```env
CORS_ALLOWED_ORIGINS=http://localhost:3000,http://localhost:5173
```

Limpiar cache:
```bash
php artisan config:clear
```

---

### 8. JWT "Token not provided" o "Unauthenticated"

**Causa**: Token no se está enviando correctamente o middleware no configurado.

**Solución**:

Verificar header en requests:
```
Authorization: Bearer tu_token_aqui
```

En Postman/Insomnia:
- Type: Bearer Token
- Token: (pegar tu JWT)

**Nota**: El middleware JWT está en stub para Módulo 0. Se implementará completo en Módulo 1.

---

### 9. "Route not found" para endpoints API

**Causa**: Rutas no registradas o cache desactualizado.

**Solución**:
```bash
# Limpiar cache de rutas
php artisan route:clear

# Listar todas las rutas disponibles
php artisan route:list

# Filtrar solo API
php artisan route:list --path=api
```

---

### 10. "500 Internal Server Error" sin detalles

**Causa**: APP_DEBUG=false oculta errores.

**Solución**:

En `.env`:
```env
APP_DEBUG=true
LOG_LEVEL=debug
```

Ver logs:
```bash
# Linux/Mac
tail -f storage/logs/laravel.log

# Windows
Get-Content storage/logs/laravel.log -Wait -Tail 50
```

---

### 11. Composer install muy lento

**Causa**: Composer descargando desde repositorios remotos.

**Solución**:
```bash
# Usar cache de Composer
composer install --prefer-dist

# Optimizar autoloader
composer dump-autoload --optimize

# Limpiar cache si hay problemas
composer clear-cache
```

---

### 12. Docker containers no inician

**Causa**: Puertos ocupados o errores en docker-compose.yml.

**Solución**:
```bash
# Ver logs de errores
docker-compose logs

# Verificar puertos en uso
# Windows
netstat -ano | findstr :8000
netstat -ano | findstr :5432
netstat -ano | findstr :6379

# Linux/Mac
lsof -i :8000
lsof -i :5432
lsof -i :6379

# Cambiar puertos en docker-compose.yml si es necesario
# Por ejemplo: "8001:80" en lugar de "8000:80"

# Reiniciar servicios
docker-compose down
docker-compose up -d
```

---

### 13. "vendor/autoload.php not found"

**Causa**: Dependencias de Composer no instaladas.

**Solución**:
```bash
composer install
```

Si da error:
```bash
# Verificar que composer.json existe
# Reinstalar dependencias
rm -rf vendor
composer clear-cache
composer install
```

---

### 14. Artisan commands no funcionan

**Causa**: Permisos del archivo artisan o PHP path incorrecto.

**Solución Linux/Mac**:
```bash
chmod +x artisan
./artisan --version
```

**Solución Windows**:
```bash
php artisan --version
```

---

### 15. OpenAPI/Swagger no se visualiza correctamente

**Causa**: Formato YAML incorrecto.

**Solución**:
```bash
# Validar YAML online
# 1. Abrir: https://editor.swagger.io/
# 2. Pegar contenido de docs/openapi.yaml
# 3. Verificar errores en panel derecho
```

---

## 🔍 Debugging Avanzado

### Habilitar Query Log

Para ver todas las queries SQL ejecutadas:

```php
// En tu controller o route
\DB::enableQueryLog();

// Tu código aqui
User::all();

// Ver queries
dd(\DB::getQueryLog());
```

### Modo de Debug Detallado

En `.env`:
```env
APP_DEBUG=true
APP_ENV=local
LOG_LEVEL=debug
LOG_CHANNEL=daily
```

### Profiling con Clockwork (Opcional)

```bash
composer require itsgoingd/clockwork --dev
```

Acceder a: `http://localhost:8000/__clockwork/`

---

## 🆘 Comandos de Rescate

Si todo falla, resetear completamente:

```bash
# 1. Limpiar todo
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# 2. Reinstalar vendor
rm -rf vendor
composer install

# 3. Recrear DB
mysql -u root -p -e "DROP DATABASE IF EXISTS coders_ia; CREATE DATABASE coders_ia;"
php artisan migrate:fresh --seed

# 4. Regenerar key
php artisan key:generate

# 5. Verificar
php artisan test
```

Con Docker:
```bash
# Reiniciar todo desde cero
docker-compose down -v
docker-compose up -d --build
docker-compose exec app composer install
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate:fresh --seed
```

---

## 📞 Cuándo Pedir Ayuda

Si después de intentar las soluciones anteriores el problema persiste:

1. **Recopilar información**:
   - Mensaje de error completo
   - Output de `php artisan --version`
   - Output de `composer --version`
   - Contenido de `storage/logs/laravel.log` (últimas líneas)
   - Output de `php artisan route:list` (si es relevante)

2. **Contactar al equipo**:
   - Canal: `#backend-dev`
   - Mencionar: @LB (Lead Backend)
   - Para infra: @IO
   - Para seguridad: @SC

3. **Formato del mensaje**:
   ```
   🐛 PROBLEMA: [Descripción breve]
   
   🔁 PASOS INTENTADOS:
   - [Lo que ya probaste]
   
   ❌ ERROR:
   ```
   [Error completo o screenshot]
   ```
   
   💻 ENTORNO:
   - OS: Windows 11 / Ubuntu 22.04
   - PHP: 8.2.x
   - Laravel: 10.x
   ```

---

## 📚 Recursos Adicionales

- [Laravel 10 Docs](https://laravel.com/docs/10.x)
- [Laravel Debug Bar](https://github.com/barryvdh/laravel-debugbar)
- [Stack Overflow - Laravel](https://stackoverflow.com/questions/tagged/laravel)
- Documentación interna: `README.md`, `SETUP_CHECKLIST.md`

---

**Tip**: Antes de buscar ayuda, ejecuta `.\VERIFY_SETUP.ps1` (Windows) o `./verify_setup.sh` (Linux/Mac) para validar el setup básico.
