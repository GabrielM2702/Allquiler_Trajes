@echo off
echo ============================================
echo   LIMPIEZA DE PROYECTO - ALQUILER TRAJES
echo ============================================
echo.

echo [1/8] Limpiando cache de aplicacion...
php artisan cache:clear

echo [2/8] Limpiando cache de configuracion...
php artisan config:clear

echo [3/8] Limpiando cache de rutas...
php artisan route:clear

echo [4/8] Limpiando vistas compiladas...
php artisan view:clear

echo [5/8] Limpiando archivos de sesion antiguos...
del /Q storage\framework\sessions\* 2>nul

echo [6/8] Limpiando logs antiguos...
del /Q storage\logs\*.log 2>nul

echo [7/8] Limpiando cache de framework...
del /Q storage\framework\cache\data\* 2>nul

echo [8/8] Optimizando proyecto...
php artisan optimize

echo.
echo ============================================
echo   LIMPIEZA COMPLETADA EXITOSAMENTE!
echo ============================================
echo.
echo El proyecto ha sido limpiado y optimizado.
echo Presiona cualquier tecla para salir...
pause >nul
