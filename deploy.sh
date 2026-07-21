#!/bin/bash
# Script de deploy para Railway y Render
# Se ejecuta automáticamente después del build

set -e

echo "🚀 Iniciando deploy de Inkillay..."

# Verificar que existe el archivo .env
if [ ! -f .env ]; then
    echo "❌ Error: archivo .env no encontrado"
    exit 1
fi

# Generar APP_KEY si no existe
if grep -q "APP_KEY=$" .env || grep -q "APP_KEY=\"\"" .env; then
    echo "🔑 Generando APP_KEY..."
    php artisan key:generate --force
fi

# Ejecutar migraciones
echo "📦 Ejecutando migraciones..."
php artisan migrate --force

# Ejecutar seeders solo si la tabla users está vacía (primer deploy)
USER_COUNT=$(php artisan tinker --execute="echo \App\Models\User::count();" 2>/dev/null | tr -d '\n')
if [ "$USER_COUNT" -eq 0 ]; then
    echo "🌱 Base de datos vacía, ejecutando seeders..."
    php artisan db:seed --force
else
    echo "✓ Base de datos ya tiene datos, omitiendo seeders"
fi

# Crear symlink para storage público
echo "🔗 Creando symlink de storage..."
php artisan storage:link

# Limpiar cachés antiguos
echo "🧹 Limpiando cachés..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Recrear cachés optimizados
echo "⚡ Optimizando para producción..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "✅ Deploy completado exitosamente!"
echo ""
echo "👤 Usuarios de prueba:"
echo "   - admin@inkillay.com / admin123"
echo "   - juan.perez@inkillay.com / vendedor123"
echo "   - maria.lopez@inkillay.com / vendedor123"
