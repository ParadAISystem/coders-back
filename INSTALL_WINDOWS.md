# 🪟 Guía de Instalación para Windows - Desde Cero

## 📋 Pre-requisitos que Vamos a Instalar

1. PHP 8.2+
2. Composer 2.0+
3. Redis (opcional)

---

## 1️⃣ Instalar PHP en Windows

### Opción A: Con XAMPP (MÁS FÁCIL - Recomendado para principiantes)

1. **Descargar XAMPP**:
   - Ir a: https://www.apachefriends.org/
   - Descargar versión con PHP 8.2+
   - Ejecutar el instalador

2. **Instalar XAMPP**:
   - Elegir componentes: PHP, MySQL (opcional), Apache
   - Instalar en: `C:\xampp`

3. **Agregar PHP al PATH**:
   - Presionar `Win + R`
   - Escribir: `sysdm.cpl`
   - Ir a pestaña "Opciones avanzadas"
   - Click en "Variables de entorno"
   - En "Variables del sistema", buscar "Path"
   - Click "Editar" → "Nuevo"
   - Agregar: `C:\xampp\php`
   - Click "Aceptar" en todas las ventanas

4. **Verificar instalación**:
   - Abrir **nueva** ventana de PowerShell (importante: nueva ventana)
   - Ejecutar:
     ```powershell
     php --version
     ```
   - Debería mostrar: `PHP 8.2.x ...`

### Opción B: PHP Manual (Para usuarios avanzados)

1. **Descargar PHP**:
   - Ir a: https://windows.php.net/download/
   - Descargar "Thread Safe" x64
   - Ejemplo: `php-8.2.x-Win32-vs16-x64.zip`

2. **Extraer**:
   - Extraer a: `C:\php`

3. **Configurar**:
   - Copiar `C:\php\php.ini-development` a `C:\php\php.ini`
   - Abrir `php.ini` con notepad
   - Descomentar (quitar `;` al inicio):
     ```ini
     extension=curl
     extension=fileinfo
     extension=mbstring
     extension=openssl
     extension=pdo_mysql
     ```

4. **Agregar al PATH**:
   - Igual que en Opción A, pero agregar: `C:\php`

5. **Verificar**:
   ```powershell
   php --version
   ```

---

## 2️⃣ Instalar Composer

### Método 1: Instalador Oficial (RECOMENDADO)

1. **Descargar Composer**:
   - Ir a: https://getcomposer.org/download/
   - Descargar: `Composer-Setup.exe`

2. **Ejecutar instalador**:
   - Ejecutar `Composer-Setup.exe`
   - El instalador detectará PHP automáticamente
   - Si no lo detecta, especificar: `C:\xampp\php\php.exe`
   - Seguir las instrucciones

3. **Verificar instalación**:
   - Abrir **nueva** ventana de PowerShell
   - Ejecutar:
     ```powershell
     composer --version
     ```
   - Debería mostrar: `Composer version 2.x.x`

### Método 2: Instalación Manual

Si el instalador no funciona:

1. **Descargar composer.phar**:
   ```powershell
   # En PowerShell
   cd C:\
   mkdir composer
   cd composer
   
   # Descargar composer
   Invoke-WebRequest -Uri https://getcomposer.org/installer -OutFile composer-setup.php
   php composer-setup.php
   del composer-setup.php
   ```

2. **Crear archivo .bat**:
   - Crear archivo `C:\composer\composer.bat` con este contenido:
     ```batch
     @echo OFF
     php "%~dp0composer.phar" %*
     ```

3. **Agregar al PATH**:
   - Variables de entorno → Path → Nuevo
   - Agregar: `C:\composer`

4. **Verificar**:
   ```powershell
   composer --version
   ```

---

## 3️⃣ Instalar Redis (Opcional)

Redis no es obligatorio para empezar. Puedes usar file cache en su lugar.

### Opción 1: Sin Redis (Más fácil)

En el archivo `.env` del proyecto, cambiar:
```env
CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
```

### Opción 2: Con Docker

Si tienes Docker Desktop instalado:

```powershell
docker run -d -p 6379:6379 --name redis redis:alpine
```

### Opción 3: Redis para Windows (Deprecado pero funciona)

1. Descargar desde: https://github.com/microsoftarchive/redis/releases
2. Instalar `Redis-x64-3.0.504.msi`
3. El servicio se inicia automáticamente

---

## 4️⃣ Verificar Todo

Ejecutar en PowerShell:

```powershell
# Verificar PHP
php --version
# Esperado: PHP 8.2.x

# Verificar Composer
composer --version
# Esperado: Composer version 2.x.x

# Verificar extensiones PHP necesarias
php -m | Select-String -Pattern "curl|fileinfo|mbstring|openssl|pdo_mysql"
```

Si todas las verificaciones pasan, **¡estás listo!**

---

## 5️⃣ Instalar el Proyecto Backend

Una vez que PHP y Composer están instalados:

```powershell
# 1. Ir a la carpeta del backend
cd C:\Users\lucas\Desktop\Coders-front-v1.0\backend

# 2. Instalar dependencias
composer install

# 3. Configurar entorno
copy .env.example .env
php artisan key:generate

# 4. Ejecutar migraciones
php artisan migrate:fresh --seed

# 6. Iniciar servidor
php artisan serve
```

En otra terminal, verificar:
```powershell
curl http://localhost:8000/api/health
```

---

## 🆘 Problemas Comunes

### PHP no se reconoce después de instalar

**Causa**: PowerShell está usando caché del PATH antiguo.

**Solución**:
1. **Cerrar TODAS las ventanas de PowerShell**
2. Abrir una **nueva** ventana
3. Ejecutar: `php --version`

Si aún no funciona:
- Verificar que la ruta esté en PATH: `$env:Path`
- Reiniciar la computadora

### Composer no se reconoce

**Solución**:
1. Cerrar y abrir nueva PowerShell
2. Verificar ruta: `where.exe composer`
3. Si no aparece, reinstalar Composer

### "Class 'DOMDocument' not found"

**Causa**: Extensión PHP faltante.

**Solución**:
1. Abrir `C:\xampp\php\php.ini` (o `C:\php\php.ini`)
2. Buscar y descomentar:
   ```ini
   extension=dom
   extension=xml
   ```
3. Guardar y reintentar

### "Could not find driver"

**Causa**: Extensión MySQL faltante.

**Solución**:
En `php.ini`:
```ini
extension=pdo_mysql
extension=mysqli
```

### Permisos denegados

**Solución**:
Ejecutar PowerShell como Administrador:
- Click derecho en PowerShell
- "Ejecutar como administrador"

---

## 📚 Recursos Adicionales

- [PHP para Windows](https://windows.php.net/)
- [Composer Docs](https://getcomposer.org/doc/)
- [XAMPP](https://www.apachefriends.org/)
- [Laravel Windows Docs](https://laravel.com/docs/10.x#installation-via-composer)

---

## ✅ Checklist de Instalación

Marca cada paso conforme lo completes:

- [ ] PHP instalado y funciona (`php --version`)
- [ ] Composer instalado y funciona (`composer --version`)
- [ ] Extensiones PHP habilitadas (curl, mbstring, openssl, pdo_mysql)
- [ ] Variables de entorno PATH configuradas
- [ ] PowerShell reiniciado después de cambios
- [ ] MySQL instalado y corriendo
- [ ] `composer install` ejecutado sin errores
- [ ] Base de datos MySQL creada
- [ ] Migraciones ejecutadas
- [ ] Servidor Laravel iniciado (`php artisan serve`)
- [ ] Health check funciona (`curl http://localhost:8000/api/health`)

---

## 🎯 Siguiente Paso

Una vez que todo esté instalado, lee: `SETUP_CHECKLIST.md`

---

**Tiempo estimado de instalación**: 15-30 minutos (primera vez)
