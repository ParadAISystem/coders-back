# 📜 Registro de Decisiones Técnicas (ADR-lite)

Este documento registra las decisiones técnicas clave tomadas durante el desarrollo del backend.

## Formato

Cada decisión incluye:
- **Fecha**: Cuándo se tomó la decisión
- **Contexto**: Por qué fue necesaria
- **Decisión**: Qué se decidió
- **Alternativas**: Qué otras opciones se consideraron
- **Consecuencias**: Impacto de la decisión

---

## ADR-001: Framework Backend - Laravel 10

**Fecha**: 2024-01-01  
**Estado**: ✅ Aceptada  
**Responsables**: LB (Lead Backend)

### Contexto
Necesitábamos seleccionar un framework PHP moderno para construir la API REST del proyecto.

### Decisión
Usar **Laravel 10** como framework principal del backend.

### Alternativas Consideradas
1. **Symfony**: Más robusto pero con curva de aprendizaje más alta
2. **Slim Framework**: Muy ligero pero requiere más configuración manual
3. **Lumen**: Versión micro de Laravel, pero está en modo mantenimiento

### Consecuencias

**Positivas**:
- Ecosistema maduro con paquetes de calidad
- ORM Eloquent potente y expresivo
- Excelente documentación en español
- Herramientas built-in (migrations, queues, cache, testing)
- Comunidad activa y soporte

**Negativas**:
- Overhead mayor que micro-frameworks
- Requiere composer y dependencias
- Curva de aprendizaje para features avanzadas

---

## ADR-002: Base de Datos - MySQL

**Fecha**: 2024-01-01  
**Estado**: ✅ Aceptada  
**Responsables**: LB, IO

### Contexto
Necesitábamos una estrategia de base de datos que ofrezca robustez, escalabilidad y compatibilidad amplia en desarrollo y producción.

### Decisión
- **Desarrollo y Producción**: MySQL 8.0+

### Alternativas Consideradas
1. **PostgreSQL**: Excelentes features avanzados pero más complejo de configurar en Windows
2. **SQLite (Dev) + PostgreSQL (Prod)**: Potenciales diferencias entre ambientes
3. **SQLite**: No escala para producción

### Consecuencias

**Positivas**:
- Mismo motor en desarrollo y producción (paridad total)
- MySQL ampliamente soportado y documentado
- Excelente rendimiento y escalabilidad
- Full-text search, JSON, índices avanzados
- Facilita troubleshooting (mismo comportamiento en todos los ambientes)

**Negativas**:
- Requiere servicio MySQL corriendo localmente o Docker
- Configuración inicial ligeramente más compleja que SQLite

---

## ADR-003: Caching y Queues - Redis

**Fecha**: 2024-01-01  
**Estado**: ✅ Aceptada  
**Responsables**: LB, IO

### Contexto
Necesitamos caching rápido y un sistema de queues para tareas asíncronas (emails, sync de repos, recordatorios).

### Decisión
Usar **Redis** para:
- Cache de aplicación
- Session storage
- Queue backend

### Alternativas Consideradas
1. **Memcached**: Solo cache, no queues
2. **RabbitMQ**: Más complejo, overhead innecesario
3. **Database queues**: Lento y añade carga a DB

### Consecuencias

**Positivas**:
- Una sola tecnología para múltiples casos de uso
- Extremadamente rápido (in-memory)
- Fácil de configurar con Laravel
- Persistencia opcional

**Negativas**:
- Requiere servicio adicional en infra
- Cache volátil (puede perderse en restart)
- Requiere monitoreo de memoria

---

## ADR-004: Autenticación - JWT con RS256

**Fecha**: 2024-01-01  
**Estado**: ✅ Aceptada  
**Responsables**: BA, SC (Seguridad)

### Contexto
Necesitamos autenticación stateless para una API REST, soportando frontend web y futuras apps móviles.

### Decisión
JWT (JSON Web Tokens) con algoritmo **RS256** (asimétrico) y refresh tokens rotativos.

### Alternativas Consideradas
1. **Laravel Sanctum con tokens API**: Simple pero no stateless
2. **OAuth2**: Demasiado complejo para MVP
3. **JWT con HS256**: Simétrico, menos seguro

### Consecuencias

**Positivas**:
- Stateless, escalable horizontalmente
- RS256 permite validar tokens sin llamar a DB
- Refresh tokens mejoran seguridad
- Compatible con apps móviles

**Negativas**:
- Tokens no son revocables instantáneamente
- Requiere gestión de claves RSA
- Más complejo que auth session tradicional

---

## ADR-005: Estilo de Código - PSR-12 con Laravel Pint

**Fecha**: 2024-01-01  
**Estado**: ✅ Aceptada  
**Responsables**: LB

### Contexto
Necesitamos consistencia en el código entre 4-5 desarrolladores backend con diferentes estilos.

### Decisión
Adoptar **PSR-12** como estándar y usar **Laravel Pint** como herramienta de formateo automático.

### Alternativas Consideradas
1. **PHP-CS-Fixer**: Más configurable pero más complejo
2. **Solo PSR-12 manual**: Sin enforcement automático
3. **Custom rules**: Difícil de mantener

### Consecuencias

**Positivas**:
- Zero-config por defecto (preset Laravel)
- Autoformating en CI/CD
- Conflictos de merge reducidos
- Code reviews enfocados en lógica, no estilo

**Negativas**:
- Cambios automáticos pueden sorprender al inicio
- Requiere ajustar editores/IDEs

---

## ADR-006: Testing - PHPUnit con Feature + Unit

**Fecha**: 2024-01-01  
**Estado**: ✅ Aceptada  
**Responsables**: LB, QA

### Contexto
Necesitamos cobertura de tests >= 80% para garantizar calidad antes de deploy.

### Decisión
- **PHPUnit** para todos los tests
- **Feature tests**: Endpoints completos (HTTP)
- **Unit tests**: Helpers, modelos, lógica de negocio
- **Coverage mínimo**: 80%

### Alternativas Consideradas
1. **Pest PHP**: Sintaxis más moderna pero menos conocido
2. **Solo feature tests**: Deja lógica interna sin probar
3. **Solo unit tests**: No prueba integración

### Consecuencias

**Positivas**:
- PHPUnit es estándar de PHP
- Feature tests capturan bugs de integración
- Unit tests rápidos para TDD
- Laravel test helpers excelentes

**Negativas**:
- Escribir tests toma tiempo
- Mantener coverage alto requiere disciplina
- Tests lentos pueden ralentizar CI

---

## ADR-007: CI/CD - GitHub Actions

**Fecha**: 2024-01-01  
**Estado**: ✅ Aceptada  
**Responsables**: IO, LB

### Contexto
Necesitamos automatizar lint, tests y security checks en cada PR.

### Decisión
Usar **GitHub Actions** con pipeline que ejecuta:
1. Laravel Pint (lint)
2. PHPUnit (tests)
3. Composer audit (seguridad)

### Alternativas Consideradas
1. **GitLab CI**: No usamos GitLab
2. **Jenkins**: Requiere infraestructura propia
3. **CircleCI**: Costo adicional

### Consecuencias

**Positivas**:
- Integrado con GitHub
- Free para repos públicos
- Fácil configuración YAML
- Cache de dependencias

**Negativas**:
- Límites de minutos en plan free
- Debugging de CI puede ser lento
- Vendor lock-in con GitHub

---

## ADR-008: API Versioning - Prefix /v1

**Fecha**: 2024-01-01  
**Estado**: ✅ Aceptada  
**Responsables**: LB

### Contexto
Necesitamos estrategia de versionado de API para evolución futura sin romper clientes.

### Decisión
Versionado por **URL prefix**: `/api/v1/...`

### Alternativas Consideradas
1. **Header-based**: `Accept: application/vnd.api+json;version=1`
2. **Query param**: `/api/users?version=1`
3. **Sin versioning**: Riesgoso para breaking changes

### Consecuencias

**Positivas**:
- Explícito y fácil de entender
- Compatible con herramientas (Postman, Swagger)
- Permite múltiples versiones simultáneas
- SEO-friendly si API es pública

**Negativas**:
- URLs más largas
- Duplicación de código entre versiones
- Requiere planificar deprecations

---

## ADR-009: Estructura de Respuestas - ResponseHelper

**Fecha**: 2024-01-01  
**Estado**: ✅ Aceptada  
**Responsables**: LB

### Contexto
Necesitamos respuestas API consistentes en formato para facilitar consumo por frontend y apps.

### Decisión
Todas las respuestas JSON siguen estructura:
```json
{
  "success": true/false,
  "message": "Human readable message",
  "data": { ... },
  "meta": { "pagination": { ... } }
}
```

Implementado en `App\Helpers\ResponseHelper`.

### Alternativas Consideradas
1. **JSON:API spec**: Muy verboso para MVP
2. **HAL**: Demasiado complejo
3. **Custom sin helper**: Inconsistente

### Consecuencias

**Positivas**:
- Consistencia total en respuestas
- Frontend puede parsear de forma predecible
- Fácil de extender (meta, errors)
- Helper reutilizable

**Negativas**:
- Wrapper adicional en JSON
- Tamaño de response ligeramente mayor
- Todos deben usar helper

---

## ADR-010: CORS - Configurable por Ambiente

**Fecha**: 2024-01-01  
**Estado**: ✅ Aceptada  
**Responsables**: LB, SC

### Contexto
Frontend y backend en diferentes dominios/puertos. Necesitamos CORS permisivo en dev, restrictivo en prod.

### Decisión
CORS configurable via `.env`:
- **Dev**: `CORS_ALLOWED_ORIGINS=http://localhost:3000`
- **Prod**: Solo dominio del frontend en producción

### Alternativas Consideradas
1. **CORS abierto (*) siempre**: Inseguro
2. **Sin CORS (mismo dominio)**: Requiere proxy/nginx
3. **Hardcoded por ambiente**: No flexible

### Consecuencias

**Positivas**:
- Flexible por ambiente
- Seguro en producción
- Fácil para desarrollo local
- Credentials (cookies) soportados

**Negativas**:
- Mal configurado puede bloquear requests
- Requiere documentar para equipo
- Debugging CORS puede ser frustrante

---

## 📝 Cómo Agregar una Decisión

Cuando tomes una decisión técnica significativa:

1. Copia el formato de ADR de arriba
2. Numera secuencialmente (ADR-011, etc)
3. Llena todos los campos
4. Commitea este archivo actualizado
5. Notifica al equipo en Slack/Discord

### Criterios para ADR

Crear ADR cuando:
- Afecta arquitectura o stack tecnológico
- Tiene impacto en múltiples módulos
- Es difícil de revertir
- Genera debate o alternativas
- Futuros devs necesitarán contexto

---

**Última actualización**: 2024-01-01  
**Mantenedor**: LB (Lead Backend)
