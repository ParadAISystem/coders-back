# 🤝 Guía de Contribución - Backend

Este documento describe cómo trabajar en el proyecto.

## 📋 Tabla de Contenidos

- [Antes de Empezar](#antes-de-empezar)
- [Flujo de Trabajo Git](#flujo-de-trabajo-git)
- [Estándares de Código](#estándares-de-código)
- [Testing](#testing)
- [Pull Requests](#pull-requests)
- [Comunicación](#comunicación)

## Antes de Empezar

### 1. Setup Completo

Asegúrate de completar `SETUP_CHECKLIST.md` antes de comenzar a desarrollar.

### 2. Asignación de Módulos

Consulta `docs/backend.md` para ver:
- Tu módulo asignado
- Dependencias con otros módulos
- Timeline esperado

### 3. Lectura Requerida

- [ ] `README.md` - Documentación general
- [ ] `SETUP_CHECKLIST.md` - Setup del proyecto
- [ ] `DECISIONS.md` - Decisiones técnicas
- [ ] `docs/openapi.yaml` - Contratos de API
- [ ] `docs/backend.md` - Plan de módulos

## Flujo de Trabajo Git

### Branches

```
main          → Producción (protegida)
develop       → Integración (protegida)
modulo-X/*    → Features por módulo
hotfix/*      → Fixes urgentes
```

### Naming Convention

```bash
# Features
modulo-1/auth-jwt-implementation
modulo-2/resources-crud
modulo-3/events-calendar

# Bugfixes
bugfix/fix-health-check-redis
bugfix/cors-headers-missing

# Hotfixes
hotfix/security-jwt-validation
```

### Workflow

```bash
# 1. Actualizar develop
git checkout develop
git pull origin develop

# 2. Crear rama feature
git checkout -b modulo-1/auth-jwt-implementation

# 3. Desarrollar (commits frecuentes)
git add .
git commit -m "feat: implement JWT token generation"

# 4. Push a remoto
git push origin modulo-1/auth-jwt-implementation

# 5. Crear Pull Request en GitHub
# (ver sección Pull Requests)

# 6. Después de merge, borrar rama local
git checkout develop
git pull origin develop
git branch -d modulo-1/auth-jwt-implementation
```

## Estándares de Código

### PSR-12

Todo el código debe seguir PSR-12. Usa Laravel Pint:

```bash
# Verificar estilo
./vendor/bin/pint --test

# Corregir automáticamente
./vendor/bin/pint
```

### Convenciones Laravel

- **Modelos**: Singular, PascalCase (`User`, `Event`)
- **Controladores**: PascalCase + `Controller` (`UserController`)
- **Rutas**: kebab-case (`/api/v1/user-profiles`)
- **Variables**: camelCase (`$userId`, `$eventData`)
- **Constantes**: UPPER_SNAKE_CASE (`MAX_UPLOAD_SIZE`)

### Estructura de Archivos

```php
<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Helpers\ResponseHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Constructor (si es necesario)
    
    // Métodos públicos (ordenados: index, show, store, update, destroy)
    
    // Métodos privados/protected
}
```

### Comentarios

- **Evitar comentarios obvios** ❌
  ```php
  // Get user by ID
  $user = User::find($id);
  ```

- **Documentar lógica compleja** ✅
  ```php
  // Calculamos el score combinando likes (60%), vistas (30%) y fecha (10%)
  // para ordenar recursos por relevancia en búsqueda semántica
  $score = ($likes * 0.6) + ($views * 0.3) + ($recencyScore * 0.1);
  ```

- **PHPDoc en métodos públicos** ✅
  ```php
  /**
   * Crea un nuevo recurso educativo con validación y upload a S3.
   *
   * @param Request $request
   * @return JsonResponse
   */
  public function store(Request $request): JsonResponse
  ```

### Seguridad

#### ❌ NUNCA

- Hardcodear credenciales o API keys
- Loggear información sensible (passwords, tokens)
- Hacer queries SQL raw sin sanitización
- Exponer stack traces en producción
- Commitear archivo `.env`

#### ✅ SIEMPRE

- Validar todos los inputs (`$request->validate()`)
- Usar preparadas statements (Eloquent lo hace)
- Sanitizar outputs con `e()` o `htmlspecialchars()`
- Rate limiting en endpoints públicos
- HTTPS en producción

## Testing

### Cobertura Mínima

- **Módulos críticos (Auth, Payments)**: > 90%
- **Módulos estándar**: > 80%
- **Helpers y utilities**: 100%

### Tipos de Tests

#### Feature Tests

Prueban endpoints completos (HTTP requests):

```php
// tests/Feature/ResourceControllerTest.php

public function test_can_create_resource_with_valid_data(): void
{
    $data = [
        'title' => 'Laravel Guide',
        'type' => 'article',
        'url' => 'https://example.com/guide',
    ];

    $response = $this->postJson('/api/v1/resources', $data);

    $response->assertStatus(201);
    $response->assertJsonStructure(['success', 'data', 'message']);
    $this->assertDatabaseHas('resources', ['title' => 'Laravel Guide']);
}
```

#### Unit Tests

Prueban lógica aislada (helpers, modelos):

```php
// tests/Unit/ResourceModelTest.php

public function test_can_calculate_relevance_score(): void
{
    $resource = Resource::factory()->create([
        'likes' => 100,
        'views' => 500,
    ]);

    $score = $resource->calculateRelevanceScore();

    $this->assertIsFloat($score);
    $this->assertGreaterThan(0, $score);
}
```

### Ejecutar Tests

```bash
# Todos
php artisan test

# Con cobertura
php artisan test --coverage --min=80

# Solo un archivo
php artisan test tests/Feature/ResourceControllerTest.php

# Solo un método
php artisan test --filter test_can_create_resource
```

### TDD (Recomendado)

1. Escribir test que falla (red)
2. Implementar código mínimo para pasar (green)
3. Refactorizar (refactor)

## Pull Requests

### Checklist Antes de PR

- [ ] Tests escritos y pasando
- [ ] Lint sin errores (`pint --test`)
- [ ] Coverage >= 80%
- [ ] Migraciones creadas si aplica
- [ ] OpenAPI actualizado
- [ ] README actualizado si aplica
- [ ] Sin `dd()`, `dump()`, `console.log()`
- [ ] `.env` no modificado (solo `.env.example`)

### Título de PR

```
[MODULO-X] Descripción concisa del cambio

Ejemplos:
[MODULO-1] Implementar JWT authentication con RS256
[MODULO-2] Agregar CRUD de recursos educativos
[BUGFIX] Corregir validación de email en registro
```

### Descripción de PR

```markdown
## 🎯 Objetivo

Implementar autenticación JWT con RS256 para el módulo 1.

## 🔨 Cambios

- Añadido JwtService para generar y validar tokens
- Implementado AuthController con endpoints: login, register, refresh
- Agregados tests de feature para flujo completo de auth
- Actualizada documentación OpenAPI

## 📝 Checklist

- [x] Tests escritos y pasando
- [x] Lint sin errores
- [x] Coverage >= 80%
- [x] OpenAPI actualizado
- [x] Sin variables de entorno hardcodeadas

## 🧪 Cómo probar

1. Ejecutar `php artisan migrate:fresh --seed`
2. POST `/api/v1/auth/register` con payload de ejemplo
3. POST `/api/v1/auth/login` con credenciales creadas
4. Verificar token JWT en respuesta

## 📸 Screenshots (opcional)

(Postman, logs, etc)

## 🔗 Issues relacionados

Closes #123
```

### Proceso de Review

1. **Crear PR** hacia `develop`
2. **CI/CD automático** (lint, tests, security)
3. **Code review** por al menos 1 reviewer
4. **Cambios solicitados** (si aplica)
5. **Approval** de reviewer
6. **Merge** (squash and merge preferido)

### Reviewers por Módulo

| Módulo | Reviewer Principal | Backup |
|--------|-------------------|--------|
| 0 - Setup | LB | IO |
| 1 - Auth | SC | LB |
| 2 - Resources | BA | LB |
| 3 - Events | BA | LB |
| 4 - Community | BB | LB |
| 5 - Repositories | BB | LB |
| 6 - IA | BC | LB |
| 7 - Security | SC | LB |
| 8 - Performance | LB | IO |
| 9 - Testing | QA | LB |

## Commits

### Conventional Commits

Formato: `<type>(<scope>): <description>`

**Types**:
- `feat`: Nueva funcionalidad
- `fix`: Bugfix
- `docs`: Cambios en documentación
- `style`: Formato, lint (sin cambios de lógica)
- `refactor`: Refactoring (sin cambios de funcionalidad)
- `test`: Agregar o modificar tests
- `chore`: Tareas de mantenimiento (deps, config)
- `perf`: Mejoras de performance

**Ejemplos**:
```
feat(auth): implement JWT token generation
fix(resources): correct pagination offset calculation
docs(api): update OpenAPI spec for events endpoints
test(auth): add integration tests for login flow
refactor(helpers): simplify ResponseHelper methods
```

## Comunicación

### Daily Async (Obligatorio)

En el canal del equipo, reportar **antes de las 10am**:

```
🟢 Ayer: Implementé endpoints de registro y login (PR #45)
🎯 Hoy: Voy a agregar refresh tokens y tests
⚠️ Bloqueos: Necesito review de PR #45 para continuar
```

### Preguntas y Dudas

- **Técnicas**: Canal `#backend-dev`
- **Arquitectura**: Mencionar a @LB
- **Seguridad**: Mencionar a @SC
- **Infraestructura**: Mencionar a @IO
- **Testing**: Mencionar a @QA

### Reportar Bugs

1. Verificar que no esté ya reportado (Issues de GitHub)
2. Crear issue con template:

```markdown
## 🐛 Descripción

El endpoint `/api/v1/resources` retorna 500 cuando el campo `url` es null.

## 🔁 Pasos para reproducir

1. POST `/api/v1/resources` con payload:
   ```json
   {
     "title": "Test",
     "url": null
   }
   ```
2. Observar error 500

## ✅ Comportamiento esperado

Debe retornar 422 con mensaje de validación.

## 🖥️ Entorno

- OS: Ubuntu 22.04
- PHP: 8.2
- Laravel: 10.x
- DB: MySQL 8.0

## 📎 Logs o Screenshots

(adjuntar)
```

## Recursos Adicionales

- [Laravel Docs](https://laravel.com/docs/10.x)
- [PSR-12 Spec](https://www.php-fig.org/psr/psr-12/)
- [Conventional Commits](https://www.conventionalcommits.org/)
- [REST API Best Practices](https://restfulapi.net/)

---