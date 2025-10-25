# Coders & IA Community - Backend API

Backend API REST para la plataforma Coders & IA Community, construido con Laravel 10, MySQL y Redis.

> **⚡ Quick Start**: Para instalación rápida en 3 pasos, ve a: [`QUICK_START.md`](QUICK_START.md)

## 📋 Requisitos

- PHP >= 8.1
- Composer >= 2.0
- MySQL >= 8.0
- Redis >= 7.0 (opcional, se puede usar file cache)
- Docker & Docker Compose (opcional pero recomendado)

> **🪟 Windows**: Si no tienes PHP/Composer instalados, sigue primero: [`INSTALL_WINDOWS.md`](INSTALL_WINDOWS.md)

## 🚀 Setup Rápido

### Opción 1: Con Docker (Recomendado)

```bash
# 1. Clonar el repositorio
cd backend

# 2. Copiar archivo de configuración
cp .env.example .env

# 3. Iniciar contenedores
docker-compose up -d

# 4. Instalar dependencias
docker-compose exec app composer install

# 5. Generar clave de aplicación
docker-compose exec app php artisan key:generate

# 6. Ejecutar migraciones y seeders
docker-compose exec app php artisan migrate --seed

# 8. Verificar instalación
curl http://localhost:8000/api/health
```

### Opción 2: Instalación Local

```bash
# 1. Instalar dependencias
composer install

# 2. Configurar entorno
cp .env.example .env
php artisan key:generate

# 3. Ejecutar migraciones
php artisan migrate --seed

# 5. Iniciar servidor de desarrollo
php artisan serve

# 6. En otra terminal, iniciar Redis
redis-server

# 7. Verificar instalación
curl http://localhost:8000/api/health
```

## 📁 Estructura del Proyecto

```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       └── HealthController.php
│   │   └── Middleware/
│   │       ├── ForceJsonResponse.php
│   │       ├── JwtAuthentication.php
│   │       └── LoginRateLimit.php
│   ├── Helpers/
│   │   ├── ResponseHelper.php
│   │   └── CacheHelper.php
│   ├── Models/
│   │   └── User.php
│   └── Providers/
│       └── AppServiceProvider.php
├── config/
│   ├── app.php
│   ├── database.php
│   ├── cors.php
│   ├── jwt.php
│   └── cache.php
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000000_create_users_table.php
│   │   ├── 2024_01_01_000001_create_refresh_tokens_table.php
│   │   └── 2024_01_01_000002_create_cache_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── UserSeeder.php
├── docs/
│   └── openapi.yaml
├── docker/
│   ├── nginx/
│   │   └── nginx.conf
│   └── php/
│       ├── opcache.ini
│       └── php.ini
├── routes/
│   ├── api.php
│   ├── web.php
│   └── console.php
├── tests/
│   ├── Feature/
│   │   ├── HealthCheckTest.php
│   │   └── ApiRoutesTest.php
│   └── Unit/
│       └── ResponseHelperTest.php
├── .env.example
├── composer.json
├── docker-compose.yml
├── Dockerfile
├── phpunit.xml
└── pint.json
```

## 🔧 Configuración

### Variables de Entorno Principales

```env
APP_NAME="Coders IA Backend"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Base de datos - MySQL
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=coders_ia
DB_USERNAME=root
DB_PASSWORD=

# Redis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379

# CORS
CORS_ALLOWED_ORIGINS=http://localhost:3000
CORS_SUPPORTS_CREDENTIALS=true

# Rate Limiting
RATE_LIMIT_PER_MINUTE=60
RATE_LIMIT_LOGIN_PER_MINUTE=5
```

## 🧪 Testing

```bash
# Ejecutar todos los tests
php artisan test

# Con cobertura
php artisan test --coverage

# Tests específicos
php artisan test --filter HealthCheckTest

# Con Docker
docker-compose exec app php artisan test
```

## 📝 Linting

```bash
# Verificar estilo de código
./vendor/bin/pint --test

# Corregir automáticamente
./vendor/bin/pint

# Con Docker
docker-compose exec app ./vendor/bin/pint
```

## 📚 Documentación API

La documentación completa de la API está disponible en formato OpenAPI:

- **Archivo**: `docs/openapi.yaml`
- **Visualizar**: Abrir con [Swagger Editor](https://editor.swagger.io/)
- **Endpoint health**: `GET /api/health`

### Endpoints Disponibles (Módulo 0)

| Método | Endpoint | Descripción | Estado |
|--------|----------|-------------|--------|
| GET | `/api/health` | Health check del sistema | ✅ Implementado |
| GET | `/` | Información de la API | ✅ Implementado |

### Endpoints Stub (Módulos 1-6)

Todos los endpoints de los módulos 1-6 están definidos como "stubs" (respuestas de placeholder) para permitir el trabajo paralelo del equipo. Cada endpoint retorna un JSON indicando que será implementado en su módulo correspondiente.

**Módulo 1 - Autenticación** (Responsable: BA, SC)
- POST `/api/v1/auth/register`
- POST `/api/v1/auth/login`
- POST `/api/v1/auth/refresh`
- POST `/api/v1/auth/logout`
- GET/PUT `/api/v1/auth/profile`

**Módulo 2 - Recursos** (Responsable: BB)
- GET `/api/v1/resources`
- GET/POST/PUT/DELETE `/api/v1/resources/{id}`
- GET `/api/v1/resources/search`

**Módulo 3 - Eventos** (Responsable: BC)
- GET `/api/v1/events`
- GET/POST/PUT/DELETE `/api/v1/events/{id}`
- GET `/api/v1/events/calendar/{year}/{month}`

**Módulo 4 - Comunidad** (Responsable: BA)
- GET `/api/v1/members`
- GET/PUT `/api/v1/members/{id}`
- POST `/api/v1/members/{id}/follow`

**Módulo 5 - Repositorios** (Responsable: BB)
- GET `/api/v1/repositories`
- GET/POST `/api/v1/repositories/{id}`
- GET `/api/v1/repositories/{id}/sync`

**Módulo 6 - IA** (Responsable: BC)
- POST `/api/v1/ai/search`
- POST `/api/v1/ai/summarize`
- GET `/api/v1/ai/suggestions`

## 🔒 Seguridad

### Implementaciones de Seguridad (Módulo 0)

- ✅ Headers de seguridad (CORS, CSP, X-Frame-Options)
- ✅ Rate limiting por IP
- ✅ Rate limiting específico para login (5 intentos/minuto)
- ✅ Sanitización de inputs (middleware)
- ✅ JWT Authentication (stub - completar en Módulo 1)
- ✅ Validación de tokens Bearer
- ⏳ HTTPS en producción (configurar en deploy)
- ⏳ Auditoría de dependencias (CI/CD)

### Usuarios de Desarrollo

```
Admin:
- Email: admin@codersiacommunity.com
- Password: password

Test User:
- Email: test@codersiacommunity.com
- Password: password
```

**⚠️ IMPORTANTE**: Cambiar estas credenciales en producción.

## 🚢 Deployment

### Preparación para Producción

```bash
# 1. Optimizar autoloader
composer install --optimize-autoloader --no-dev

# 2. Cachear configuración
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 3. Ejecutar migraciones
php artisan migrate --force

# 4. Configurar MySQL en .env para producción
DB_CONNECTION=mysql

# 5. Configurar variables de producción
APP_ENV=production
APP_DEBUG=false
```

### Con Docker

```bash
# Build imagen de producción
docker build -t coders-ia-backend:latest .

# Deploy con docker-compose
docker-compose -f docker-compose.prod.yml up -d
```

## 📊 Monitoreo

### Health Check

```bash
curl http://localhost:8000/api/health
```

Respuesta esperada:
```json
{
  "success": true,
  "message": "Health check completed",
  "data": {
    "status": "operational",
    "timestamp": "2024-01-01T00:00:00.000000Z",
    "services": {
      "database": {
        "status": "healthy",
        "connection": "mysql"
      },
      "redis": {
        "status": "healthy"
      }
    }
  }
}
```

## 🤝 Contribución

### Flujo de Trabajo

1. Crear una rama desde `develop` con el formato: `modulo-X/feature-name`
2. Implementar cambios siguiendo PSR-12
3. Ejecutar tests y linting: `php artisan test && ./vendor/bin/pint`
4. Crear Pull Request hacia `develop`
5. Esperar revisión de código y aprobación
6. Merge automático después de pasar CI/CD

### Checklist de PR

- [ ] Código sigue estilo PSR-12 (pint)
- [ ] Tests escritos y pasando (> 80% coverage)
- [ ] Documentación OpenAPI actualizada
- [ ] README actualizado si es necesario
- [ ] Variables de entorno documentadas
- [ ] Migraciones creadas si aplica
- [ ] Sin secretos en el código

## 📞 Soporte

- **Equipo Backend**: LB (Lead), BA, BB, BC
- **Infraestructura**: IO (Co-owner), LB
- **Seguridad**: SC
- **QA**: QA Team

## 📝 Notas de Desarrollo

### Módulo 0 - Completado ✅

- Estructura Laravel 10
- Configuración base (DB, Redis, JWT, CORS)
- Middleware (Auth stub, Rate Limit, JSON Response)
- Helpers (Response, Cache)
- Health check endpoint
- Migraciones base (users, refresh_tokens, cache)
- Tests base (Feature + Unit)
- Docker setup completo
- CI/CD con GitHub Actions
- Documentación OpenAPI

### Próximos Pasos

**Módulo 1 - Autenticación** (Semanas 1-2)
- Implementar registro de usuarios
- Login con JWT RS256
- Refresh tokens con rotación
- Verificación de email
- Recuperación de contraseña
- Gestión de perfil

Los demás módulos seguirán según el cronograma definido en `docs/backend.md`.

## 📜 Licencia

MIT License - Coders & IA Community
