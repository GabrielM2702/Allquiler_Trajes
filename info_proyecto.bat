@echo off
chcp 65001 >nul
echo ═══════════════════════════════════════════
echo   INFORMACIÓN DEL PROYECTO
echo ═══════════════════════════════════════════
echo.

echo 📦 TAMAÑO DE CARPETAS:
echo.
powershell -Command "$folders = @('vendor', 'node_modules', 'storage', 'public', 'app', 'resources'); foreach($folder in $folders) { $path = $folder; if(Test-Path $path) { $size = (Get-ChildItem $path -Recurse -ErrorAction SilentlyContinue | Measure-Object -Property Length -Sum).Sum / 1MB; Write-Output ('{0,-15} : {1,8:N2} MB' -f $folder, $size) } }"

echo.
echo 📊 ESTADÍSTICAS:
echo.
powershell -Command "$phpFiles = (Get-ChildItem -Path app,resources,routes,database -Include *.php -Recurse -ErrorAction SilentlyContinue).Count; $bladeFiles = (Get-ChildItem -Path resources/views -Include *.blade.php -Recurse -ErrorAction SilentlyContinue).Count; Write-Output \"Archivos PHP    : $phpFiles\"; Write-Output \"Archivos Blade  : $bladeFiles\""

echo.
echo 🗄️ BASE DE DATOS:
echo.
php artisan db:show --counts 2>nul || echo No se pudo conectar a la base de datos

echo.
echo ═══════════════════════════════════════════
echo.
pause
