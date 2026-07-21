@echo off
echo ============================================
echo   OPTIMIZACION PARA PRODUCCION
echo ============================================
echo.
echo ADVERTENCIA: Este script optimiza el proyecto
echo para produccion. Solo usar en servidor final.
echo.
echo Presiona Ctrl+C para cancelar o
pause

echo.
echo [1/6] Limpiando caches existentes...
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo [2/6] Cacheando configuracion...
php artisan config:cache

echo [3/6] Cacheando rutas...
php artisan route:cache

echo [4/6] Optimizando autoloader...
composer dump-autoload --optimize --no-dev

echo [5/6] Compilando assets...
npm run build

echo [6/6] Optimizando Laravel...
php artisan optimize

echo.
echo ============================================
echo   OPTIMIZACION COMPLETADA!
echo ============================================
echo.
echo El proyecto esta listo para produccion.
echo.
pause
