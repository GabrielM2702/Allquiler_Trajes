#!/bin/bash
# Script de deploy para Render
# Las variables de entorno las inyecta Render automáticamente

set -e

echo "🚀 Iniciando deploy de Inkillay..."

# En Render las variables llegan como env vars, no como archivo .env
# Crear el .env a partir de las variables de entorno disponibles
if [ ! -f .env ]; then
    echo "📝 Generando archivo .env desde variables de entorno..."
    cat > .env <<EOF
APP_NAME="${APP_NAME:-Inkillay}"
APP_ENV="${APP_ENV:-production}"
APP_KEY="${APP_KEY:-}"
APP_DEBUG="${APP_DEBUG:-false}"
APP_URL="${APP_URL:-http://localhost}"

LOG_CHANNEL="${LOG_CHANNEL:-errorlog}"
LOG_LEVEL="${LOG_LEVEL:-error}"

DB_CONNECTION="${DB_CONNECTION:-pgsql}"
DB_HOST="${DB_HOST:-127.0.0.1}"
DB_PORT="${DB_PORT:-5432}"
DB_DATABASE="${DB_DATABASE:-laravel}"
DB_USERNAME="${DB_USERNAME:-root}"
DB_PASSWORD="${DB_PASSWORD:-}"

SESSION_DRIVER="${SESSION_DRIVER:-database}"
SESSION_LIFETIME="${SESSION_LIFETIME:-120}"

CACHE_STORE="${CACHE_STORE:-database}"
QUEUE_CONNECTION="${QUEUE_CONNECTION:-database}"
FILESYSTEM_DISK="${FILESYSTEM_DISK:-public}"

BROADCAST_CONNECTION="${BROADCAST_CONNECTION:-log}"
MAIL_MAILER="${MAIL_MAILER:-log}"
MAIL_FROM_ADDRESS="${MAIL_FROM_ADDRESS:-noreply@inkillay.com}"
MAIL_FROM_NAME="${MAIL_FROM_NAME:-Inkillay}"
EOF
    echo "✓ Archivo .env generado"
fi

# Generar APP_KEY si no existe
if grep -q 'APP_KEY=""' .env || grep -q "APP_KEY=$" .env; then
    echo "🔑 Generando APP_KEY..."
    php artisan key:generate --force
fi

# Ejecutar migraciones
echo "📦 Ejecutando migraciones..."
php artisan migrate --force

# Ejecutar seeders solo si la BD está vacía (primer deploy)
USER_COUNT=$(php artisan tinker --execute="echo \App\Models\User::count();" 2>/dev/null | tr -d '\n' | grep -o '[0-9]*' | head -1)
if [ -z "$USER_COUNT" ] || [ "$USER_COUNT" -eq 0 ]; then
    echo "🌱 Base de datos vacía, ejecutando seeders..."
    php artisan db:seed --force
else
    echo "✓ Base de datos ya tiene datos, omitiendo seeders"
fi

# Crear symlink para storage público
echo "🔗 Creando symlink de storage..."
php artisan storage:link --force 2>/dev/null || true

# Limpiar y recrear cachés
echo "⚡ Optimizando para producción..."
php artisan config:cache
php artisan route:cache
# view:cache se omite — las vistas se compilan en tiempo real

echo "✅ Deploy completado exitosamente!"
echo ""
echo "👤 Usuarios de prueba:"
echo "   - admin@inkillay.com / admin123"
echo "   - juan.perez@inkillay.com / vendedor123"
