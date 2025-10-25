# 🚀 Backend Setup Checklist - Módulo 0

Este checklist está diseñado para que el equipo pueda verificar rápidamente que el setup inicial está completo y funcional.

## 📋 Prerequisitos

- [ ] PHP 8.1+ instalado (`php --version`)
- [ ] Composer instalado (`composer --version`)
- [ ] Docker y Docker Compose instalados (opcional)
- [ ] Git configurado
- [ ] Editor con soporte para Laravel (VSCode, PHPStorm)

## 🔧 Instalación

### Con Docker 

- [ ] Copiar `.env.example` a `.env`
- [ ] Ejecutar `docker-compose up -d`
- [ ] Ejecutar `docker-compose exec app composer install`
- [ ] Ejecutar `docker-compose exec app php artisan key:generate`
- [ ] Ejecutar migraciones: `docker-compose exec app php artisan migrate --seed`
- [ ] Verificar servicios: `docker-compose ps` (todos deben estar "Up")

### Sin Docker

- [ ] Ejecutar `composer install`
- [ ] Copiar `.env.example` a `.env`
- [ ] Ejecutar `php artisan key:generate`
- [ ] Iniciar Redis: `redis-server`
- [ ] Ejecutar migraciones: `php artisan migrate --seed`
- [ ] Iniciar servidor: `php artisan serve`

## ✅ Verificación

### Servicios

- [ ] **API funcionando**: `curl http://localhost:8000/` → debe retornar JSON con info de la API
- [ ] **Health check**: `curl http://localhost:8000/api/health` → status "operational"
- [ ] **Base de datos**: Health check debe mostrar DB "healthy"
- [ ] **Redis**: Health check debe mostrar Redis "healthy"

### Endpoints Stub

Todos estos endpoints deben retornar un mensaje indicando que serán implementados en su módulo:

- [ ] `POST http://localhost:8000/api/v1/auth/register`
- [ ] `POST http://localhost:8000/api/v1/auth/login`
- [ ] `GET http://localhost:8000/api/v1/resources`
- [ ] `GET http://localhost:8000/api/v1/events`
- [ ] `GET http://localhost:8000/api/v1/members`
- [ ] `GET http://localhost:8000/api/v1/repositories`

### Tests

- [ ] Ejecutar tests: `php artisan test` o `docker-compose exec app php artisan test`
- [ ] Todos los tests deben pasar ✓
- [ ] Cobertura debe ser > 80%

### Code Quality

- [ ] Ejecutar Pint (linter): `./vendor/bin/pint --test`
- [ ] No debe haber errores de estilo

### Documentación

- [ ] Abrir `docs/openapi.yaml` en [Swagger Editor](https://editor.swagger.io/)
- [ ] Verificar que todos los endpoints están documentados
- [ ] Leer `README.md` completo

## 🎯 Post-Setup

### Configuración del Entorno

- [ ] Revisar variables en `.env`
- [ ] Configurar CORS para frontend: `CORS_ALLOWED_ORIGINS`
- [ ] Ajustar rate limits si es necesario
- [ ] Configurar logs: `LOG_CHANNEL` y `LOG_LEVEL`

### Acceso a Usuarios de Desarrollo

Probar login con credenciales de desarrollo:

- [ ] Admin: `admin@codersiacommunity.com` / `password`
- [ ] Test User: `test@codersiacommunity.com` / `password`

### Git

- [ ] Verificar que `.env` no está en git: `git status` (debe estar ignorado)
- [ ] Crear rama de trabajo: `git checkout -b modulo-X/feature-name`

## 🔐 Seguridad

- [ ] Verificar que `.env` está en `.gitignore`
- [ ] No hay credenciales hardcodeadas en el código
- [ ] Headers de seguridad configurados (ver nginx.conf)
- [ ] Rate limiting activo

## 📊 Monitoreo y Logs

- [ ] Logs accesibles en `storage/logs/laravel.log`
- [ ] Formato de logs es JSON estructurado
- [ ] Health check muestra métricas de servicios

## 🚀 CI/CD

- [ ] GitHub Actions configurado (`.github/workflows/backend-ci.yml`)
- [ ] Pipeline incluye: lint, tests, security audit
- [ ] Badge de CI en README (opcional)

## 📝 Documentación

- [ ] `README.md` leído y comprendido
- [ ] `docs/backend.md` revisado (plan de módulos)
- [ ] `docs/openapi.yaml` explorado
- [ ] Este checklist completado

## 👥 Comunicación con el Equipo

- [ ] Informar en el canal del equipo que setup está completo
- [ ] Compartir resultado del health check
- [ ] Reportar cualquier issue o blocker
- [ ] Confirmar módulo asignado y fechas

## 🆘 Troubleshooting

### Error: "Class not found"
```bash
composer dump-autoload
```

### Error: "Permission denied" en storage/
```bash
chmod -R 775 storage bootstrap/cache
```

### Error: Redis connection refused
```bash
# Verificar que Redis está corriendo
redis-cli ping
# Debe responder: PONG
```

### Error: Database connection failed
```bash
# Verificar que MySQL esté corriendo y las credenciales en .env sean correctas
php artisan migrate --seed
```

### Tests fallan
```bash
# Limpiar cache
php artisan config:clear
php artisan cache:clear
php artisan test
```

## ✨ Próximos Pasos

Una vez completado este checklist:

1. **Módulo 1 (BA, SC)**: Implementar autenticación completa con JWT
2. **Módulo 2 (BB)**: Implementar gestión de recursos
3. **Módulo 3 (BC)**: Implementar calendario y eventos
4. Seguir cronograma en `docs/backend.md`

## 📞 Contacto

¿Problemas con el setup?
- **Lead Backend**: LB
- **Infraestructura**: IO
- **Seguridad**: SC

---

**Fecha de setup completado**: _________________  
**Nombre**: _________________  
**Módulo asignado**: _________________
