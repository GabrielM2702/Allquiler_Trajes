# 🚀 GUÍA DE OPTIMIZACIÓN - ALQUILER DE TRAJES

## ✅ Limpieza Realizada

### 1. **Cachés Limpiados**
- ✅ Cache de aplicación
- ✅ Cache de configuración
- ✅ Cache de rutas
- ✅ Vistas compiladas
- ✅ Sesiones antiguas
- ✅ Logs antiguos

### 2. **Optimizaciones Aplicadas**
- ✅ Rutas optimizadas y cacheadas
- ✅ Configuración cacheada
- ✅ Vistas pre-compiladas
- ✅ Autoloader optimizado

## 📊 Tamaño del Proyecto

```
vendor/       : ~57 MB  (dependencias PHP - NECESARIO)
node_modules/ : ~55 MB  (dependencias Node - NECESARIO)
storage/      : ~0.6 MB (archivos temporales - LIMPIADO)
public/build/ : ~0.2 MB (assets compilados)
```

**Total aproximado:** ~113 MB (optimizado)

## 🛠️ Comandos de Limpieza

### Limpieza Rápida (usar este script)
```bash
limpiar_proyecto.bat
```

### Limpieza Manual
```bash
# Limpiar todos los cachés
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimizar proyecto
php artisan optimize
```

### Limpieza Profunda (solo si es necesario)
```bash
# ADVERTENCIA: Esto eliminará vendor y node_modules
# Tendrás que reinstalarlos después

# Eliminar vendor
rd /s /q vendor

# Reinstalar dependencias PHP
composer install --optimize-autoloader --no-dev

# Eliminar node_modules
rd /s /q node_modules

# Reinstalar dependencias Node
npm install --production
```

## 🎯 Recomendaciones de Uso

### Desarrollo
```bash
# Usar modo desarrollo (con devtools)
composer install
npm install
npm run dev
```

### Producción
```bash
# Usar modo producción (optimizado)
composer install --optimize-autoloader --no-dev
npm install --production
npm run build
php artisan optimize
```

## 📁 Archivos Ignorados (.gitignore)

Los siguientes archivos NO se subirán a Git:
- `/vendor/` - Dependencias PHP
- `/node_modules/` - Dependencias Node
- `/storage/logs/` - Logs
- `/storage/framework/cache/` - Cachés
- `/storage/framework/sessions/` - Sesiones
- `.env` - Variables de entorno

## 🔄 Mantenimiento Regular

### Cada Día
```bash
php artisan cache:clear
```

### Cada Semana
```bash
limpiar_proyecto.bat
```

### Cada Mes
```bash
# Actualizar dependencias
composer update
npm update
php artisan optimize
```

## ⚠️ Notas Importantes

1. **vendor/** y **node_modules/** son NECESARIOS
   - No los elimines a menos que vayas a reinstalarlos
   - Son las librerías que usa el proyecto

2. **storage/** es donde Laravel guarda cachés temporales
   - Es seguro limpiar estos archivos
   - Laravel los regenerará automáticamente

3. **public/build/** contiene assets compilados
   - Si lo eliminas, ejecuta `npm run build`

4. **.env** contiene configuración sensible
   - NUNCA lo subas a Git
   - Mantenlo siempre privado

## 🚀 Mejoras de Rendimiento

### Base de Datos
```bash
# Optimizar base de datos
php artisan db:optimize
```

### Imágenes
- Comprimir imágenes antes de subirlas
- Usar formatos modernos (WebP)
- Tamaño recomendado: máximo 500KB por imagen

### Código
- ✅ Ya está optimizado con cache de rutas
- ✅ Ya está optimizado con cache de configuración
- ✅ Ya está optimizado con cache de vistas

## 📞 Soporte

Si el proyecto sigue sintiéndose pesado:

1. Verifica que no estés en modo desarrollo
2. Ejecuta `limpiar_proyecto.bat`
3. Reinicia el servidor Apache
4. Limpia el cache del navegador (Ctrl + F5)

---
**Última optimización:** $(Get-Date -Format "yyyy-MM-dd HH:mm")
