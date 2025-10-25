# 📁 Estructura del Proyecto Backend

## Vista General

```
backend/
├── 📂 app/                          # Código de aplicación
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php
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
│
├── 📂 bootstrap/                    # Bootstrap de Laravel
│   └── app.php
│
├── 📂 config/                       # Archivos de configuración
│   ├── app.php
│   ├── cache.php
│   ├── cors.php
│   ├── database.php
│   ├── jwt.php
│   └── logging.php
│
├── 📂 database/                     # Migraciones y seeds
│   ├── migrations/
│   │   ├── 2024_01_01_000000_create_users_table.php
│   │   ├── 2024_01_01_000001_create_refresh_tokens_table.php
│   │   └── 2024_01_01_000002_create_cache_table.php
│   ├── seeders/
│   │   ├── DatabaseSeeder.php
│   │   └── UserSeeder.php
│
├── 📂 docs/                         # Documentación
│   └── openapi.yaml                 # Especificación OpenAPI
│
├── 📂 docker/                       # Configuración Docker
│   ├── nginx/
│   │   └── nginx.conf
│   └── php/
│       ├── opcache.ini
│       └── php.ini
│
├── 📂 public/                       # Punto de entrada público
│   ├── .htaccess
│   ├── index.php
│   └── robots.txt
│
├── 📂 routes/                       # Rutas de la aplicación
│   ├── api.php                      # Rutas API (REST)
│   ├── console.php                  # Comandos artisan
│   └── web.php                      # Rutas web
│
├── 📂 storage/                      # Storage (logs, cache, etc)
│   ├── app/
│   ├── framework/
│   │   ├── cache/
│   │   ├── sessions/
│   │   ├── testing/
│   │   └── views/
│   └── logs/
│       └── laravel.log
│
├── 📂 tests/                        # Tests automatizados
│   ├── Feature/
│   │   ├── ApiRoutesTest.php
│   │   └── HealthCheckTest.php
│   ├── Unit/
│   │   └── ResponseHelperTest.php
│   ├── CreatesApplication.php
│   └── TestCase.php
│
├── 📄 .editorconfig                 # Configuración de editor
├── 📄 .env.example                  # Template de variables de entorno
├── 📄 .gitignore                    # Archivos ignorados por Git
├── 📄 artisan                       # CLI de Laravel
├── 📄 composer.json                 # Dependencias PHP
├── 📄 CONTRIBUTING.md               # Guía de contribución
├── 📄 DECISIONS.md                  # Decisiones técnicas (ADR)
├── 📄 docker-compose.yml            # Orquestación Docker
├── 📄 Dockerfile                    # Imagen Docker
├── 📄 INSTALL.md                    # Guía de instalación rápida
├── 📄 Makefile                      # Comandos comunes
├── 📄 phpunit.xml                   # Configuración de tests
├── 📄 pint.json                     # Configuración de linter
├── 📄 README.md                     # Documentación principal
├── 📄 SETUP_CHECKLIST.md            # Checklist de setup
└── 📄 STRUCTURE.md                  # Este archivo
```

## 🎯 Módulos por Responsable

### Módulo 0 - Setup e Infraestructura ✅ COMPLETO
**Responsables**: LB (Owner), IO (Co-owner)

```
✅ Estructura Laravel 10
✅ Configuraciones (DB, Redis, JWT, CORS)
✅ Middleware base
✅ Helpers (Response, Cache)
✅ Health check endpoint
✅ Migraciones base
✅ Tests base
✅ Docker setup
✅ CI/CD con GitHub Actions
✅ Documentación completa
```

### Módulo 1 - Autenticación (Próximo)
**Responsables**: BA (Owner), SC (Apoyo)
**Dependencias**: Módulo 0 ✅

```
📝 Implementar en: app/Http/Controllers/Api/AuthController.php
📝 Servicios en: app/Services/JwtService.php
📝 Requests en: app/Http/Requests/Auth/
📝 Tests en: tests/Feature/AuthTest.php
```

**Endpoints a implementar**:
- POST `/api/v1/auth/register`
- POST `/api/v1/auth/login`
- POST `/api/v1/auth/refresh`
- POST `/api/v1/auth/logout`
- GET/PUT `/api/v1/auth/profile`

### Módulo 2 - Recursos
**Responsable**: BB
**Dependencias**: Módulo 0 ✅, Módulo 1

```
📝 app/Http/Controllers/Api/ResourceController.php
📝 app/Models/Resource.php
📝 database/migrations/..._create_resources_table.php
📝 tests/Feature/ResourceTest.php
```

### Módulo 3 - Eventos y Calendario
**Responsable**: BC
**Dependencias**: Módulo 0 ✅, Módulo 1

```
📝 app/Http/Controllers/Api/EventController.php
📝 app/Models/Event.php
📝 database/migrations/..._create_events_table.php
📝 tests/Feature/EventTest.php
```

### Módulo 4 - Comunidad y Perfiles
**Responsable**: BA
**Dependencias**: Módulo 0 ✅, Módulo 1

```
📝 app/Http/Controllers/Api/MemberController.php
📝 app/Models/Member.php
📝 database/migrations/..._create_members_table.php
📝 tests/Feature/MemberTest.php
```

### Módulo 5 - Repositorios
**Responsable**: BB
**Dependencias**: Módulo 0 ✅, Módulo 1

```
📝 app/Http/Controllers/Api/RepositoryController.php
📝 app/Models/Repository.php
📝 app/Services/GitHubService.php
📝 tests/Feature/RepositoryTest.php
```

### Módulo 6 - IA y Búsqueda Semántica
**Responsable**: BC
**Dependencias**: Módulos 2, 4, 5

```
📝 app/Http/Controllers/Api/AIController.php
📝 app/Services/EmbeddingService.php
📝 app/Services/SearchService.php
📝 tests/Feature/AITest.php
```

## 📊 Diagrama de Dependencias

```
Módulo 0 (Setup)
    ↓
Módulo 1 (Auth)
    ↓
    ├─→ Módulo 2 (Recursos)
    ├─→ Módulo 3 (Eventos)
    ├─→ Módulo 4 (Comunidad)
    └─→ Módulo 5 (Repositorios)
            ↓
        Módulo 6 (IA)

Transversales (Continuos):
- Módulo 7: Seguridad (SC)
- Módulo 8: Performance (LB)
- Módulo 9: Testing/Obs (QA)
```

## 🔧 Archivos Clave por Función

### Configuración
- `.env.example` - Variables de entorno
- `config/*.php` - Configuración de Laravel
- `docker-compose.yml` - Servicios Docker
- `phpunit.xml` - Configuración de tests

### Documentación
- `README.md` - Documentación principal
- `INSTALL.md` - Guía de instalación rápida
- `CONTRIBUTING.md` - Guía de contribución
- `SETUP_CHECKLIST.md` - Checklist de setup
- `DECISIONS.md` - Decisiones técnicas (ADR)
- `docs/openapi.yaml` - Especificación de API

### Desarrollo
- `routes/api.php` - Definición de rutas
- `app/Helpers/*.php` - Utilidades globales
- `app/Http/Middleware/*.php` - Middleware custom

### Testing
- `tests/Feature/*` - Tests de endpoints
- `tests/Unit/*` - Tests unitarios

### DevOps
- `Dockerfile` - Imagen Docker
- `docker-compose.yml` - Orquestación
- `.github/workflows/backend-ci.yml` - CI/CD
- `Makefile` - Comandos comunes

## 🎨 Patrones de Diseño Usados

### Repository Pattern
```
Controller → Service → Repository → Model → DB
```

### Service Layer
```
app/Services/
├── AuthService.php
├── JwtService.php
├── ResourceService.php
└── ...
```

### Response Helper Pattern
```php
// En controllers
return ResponseHelper::success($data, 'Message');
return ResponseHelper::error('Error', 400);
```

### Middleware Pipeline
```
Request → ForceJsonResponse → JwtAuth → RateLimit → Controller
```

## 📏 Convenciones de Nombres

| Tipo | Convención | Ejemplo |
|------|-----------|---------|
| Modelo | Singular PascalCase | `User`, `Event` |
| Controller | PascalCase + Controller | `UserController` |
| Middleware | PascalCase | `JwtAuthentication` |
| Helper | PascalCase + Helper | `ResponseHelper` |
| Service | PascalCase + Service | `JwtService` |
| Migration | snake_case | `create_users_table` |
| Ruta API | kebab-case | `/user-profiles` |
| Variable | camelCase | `$userId` |
| Constante | UPPER_SNAKE_CASE | `MAX_UPLOAD_SIZE` |

## 🚀 Flujo de Request

```
1. nginx (puerto 80) → PHP-FPM (puerto 9000)
2. public/index.php → bootstrap/app.php
3. Middleware Pipeline:
   - ForceJsonResponse
   - CORS
   - RateLimit
   - JwtAuth (si aplica)
4. Router (routes/api.php)
5. Controller
6. Service (lógica de negocio)
7. Model/Repository
8. Database (MySQL)
9. Response (via ResponseHelper)
10. JSON → Cliente
```

## 📦 Paquetes Principales

| Paquete | Versión | Uso |
|---------|---------|-----|
| laravel/framework | ^10.0 | Framework base |
| tymon/jwt-auth | ^2.0 | JWT authentication |
| predis/predis | ^2.0 | Cliente Redis |
| laravel/sanctum | ^3.2 | API tokens |
| guzzlehttp/guzzle | ^7.2 | HTTP client |
| laravel/pint | ^1.0 | Code linter |
| phpunit/phpunit | ^10.0 | Testing |

## 📝 Próximos Pasos

1. ✅ **Módulo 0 completado** - Base lista para desarrollo
2. ⏭️ **Módulo 1** - Implementar autenticación JWT (BA, SC)
3. ⏭️ **Módulos 2-5** - Features paralelas
4. ⏭️ **Módulo 6** - IA y búsqueda semántica
5. 🔄 **Módulos 7-9** - Transversales continuos

---

**Última actualización**: 2024-01-01  
**Módulo actual**: 0 (Setup) ✅ COMPLETO
