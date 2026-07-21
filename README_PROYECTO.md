# 🎭 Sistema de Alquiler de Trajes de Danzas Peruanas

## 📋 Descripción

Sistema web desarrollado en Laravel 13 para la gestión completa de un negocio de alquiler de trajes típicos de danzas peruanas. Permite administrar inventario, clientes, alquileres, pagos, mantenimientos y configuración de mora.

## ⚠️ Nota Importante

El nombre de la carpeta del proyecto contiene un error ortográfico: "**Allquiler_Trajes**" (con doble 'l'). El nombre correcto en español es "**Alquiler**" (con una sola 'l'). Todas las referencias internas del código usan la ortografía correcta.

## 🚀 Características Principales

### ✅ Gestión de Trajes
- Catálogo completo de trajes por región, provincia y distrito
- Control de stock disponible y total
- Estados: Disponible, Alquilado, Mantenimiento, Baja
- Categorización por tipo de danza
- Tallas y géneros
- Imágenes y descripciones detalladas

### 👥 Gestión de Clientes
- Registro completo de datos personales
- Historial de alquileres
- Cálculo automático de totales gastados
- Control de mora pendiente
- Validación de elegibilidad para alquilar

### 📅 Sistema de Alquileres
- Generación automática de códigos únicos
- Control de fechas de entrega y devolución
- Cálculo automático de días de alquiler
- Gestión de garantías
- Estados: Pendiente, Activo, Devuelto, Devuelto con Mora, Cancelado
- Detalle por cada traje alquilado
- Control de estado de trajes (entrega vs devolución)

### 💰 Gestión de Pagos
- Múltiples tipos de pago: Alquiler, Mora, Garantía, Devolución de Garantía
- Métodos de pago: Efectivo, Tarjeta, Transferencia, Yape, Plin, Otro
- Generación automática de números de recibo
- Referencias de pago
- Trazabilidad completa

### ⚙️ Configuración de Mora
- Cálculo automático de mora por días de retraso
- Dos tipos de cálculo: Monto fijo o porcentaje
- Días de gracia configurables
- Solo una configuración activa a la vez

### 🔧 Mantenimientos
- Registro de mantenimientos por traje
- Tipos: Limpieza, Reparación, Revisión, Otro
- Estados: Pendiente, En Proceso, Completado
- Control de costos
- Actualización automática de estado de trajes

### 📍 Ubicación Geográfica
- Regiones del Perú
- Provincias por región
- Distritos por provincia
- Clasificación de trajes por origen geográfico

## 🛠️ Tecnologías

- **Backend:** Laravel 13 (PHP 8.3)
- **Base de Datos:** MySQL 8.0
- **Frontend:** Blade Templates, Vite, TailwindCSS 4.0
- **Autenticación:** Laravel Sanctum (preparado)

## 📦 Estructura del Proyecto

```
Allquiler_Trajes/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── Controller.php
│   ├── Models/
│   │   ├── Alquiler.php
│   │   ├── Categoria.php
│   │   ├── Cliente.php
│   │   ├── ConfiguracionMora.php
│   │   ├── DetalleAlquiler.php
│   │   ├── Distrito.php
│   │   ├── Mantenimiento.php
│   │   ├── Pago.php
│   │   ├── Provincia.php
│   │   ├── Region.php
│   │   ├── Traje.php
│   │   └── User.php
│   └── Providers/
├── database/
│   ├── migrations/
│   │   ├── 2026_07_17_001206_create_regiones_table.php
│   │   ├── 2026_07_17_001207_create_provincias_table.php
│   │   ├── 2026_07_17_001208_create_distritos_table.php
│   │   ├── 2026_07_17_001209_create_categorias_table.php
│   │   ├── 2026_07_17_001210_create_trajes_table.php
│   │   ├── 2026_07_17_001211_create_clientes_table.php
│   │   ├── 2026_07_17_001212_create_alquileres_table.php
│   │   ├── 2026_07_17_001213_create_detalle_alquileres_table.php
│   │   ├── 2026_07_17_001214_create_pagos_table.php
│   │   ├── 2026_07_17_001215_create_configuracion_mora_table.php
│   │   └── 2026_07_17_001216_create_mantenimientos_table.php
│   ├── seeders/
│   ├── schema_mejorado_v2.sql
│   ├── datos_iniciales_v2.sql
│   └── RESUMEN_VERSION_MEJORADA.md
├── routes/
│   ├── web.php
│   └── console.php
└── ...
```

## 🔗 Relaciones del Modelo de Datos

### Alquiler
- Pertenece a: Cliente, User
- Tiene muchos: DetalleAlquiler, Pago

### Cliente
- Tiene muchos: Alquiler

### Traje
- Pertenece a: Region, Provincia, Distrito, Categoria
- Tiene muchos: DetalleAlquiler, Mantenimiento

### DetalleAlquiler
- Pertenece a: Alquiler, Traje

### Pago
- Pertenece a: Alquiler, User

### Mantenimiento
- Pertenece a: Traje, User

### Region → Provincia → Distrito
- Jerarquía geográfica

## 📊 Base de Datos

### Configuración
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=alquiler_trajes
DB_USERNAME=root
DB_PASSWORD=
```

### Tablas Principales
- `regiones` - Regiones del Perú
- `provincias` - Provincias por región
- `distritos` - Distritos por provincia
- `categorias` - Categorías de trajes
- `trajes` - Inventario de trajes
- `clientes` - Clientes del negocio
- `alquileres` - Registros de alquileres
- `detalle_alquileres` - Detalle de trajes por alquiler
- `pagos` - Pagos realizados
- `configuracion_mora` - Configuración de cálculo de mora
- `mantenimientos` - Mantenimientos de trajes

## 🚀 Instalación

### Requisitos Previos
- PHP 8.3 o superior
- Composer
- MySQL 8.0 o superior
- Node.js y npm
- XAMPP (o equivalente)

### Pasos de Instalación

1. **Clonar o copiar el proyecto** (ya está en `c:\xampp\htdocs\Allquiler_Trajes`)

2. **Instalar dependencias de PHP**
```bash
composer install
```

3. **Configurar archivo de entorno**
```bash
cp .env.example .env
```

4. **Generar clave de aplicación**
```bash
php artisan key:generate
```

5. **Crear la base de datos**
- Abrir phpMyAdmin o MySQL CLI
- Crear base de datos: `alquiler_trajes`

6. **Ejecutar migraciones**
```bash
php artisan migrate
```

7. **Ejecutar seeders (cuando estén disponibles)**
```bash
php artisan db:seed
```

8. **Instalar dependencias de Node.js**
```bash
npm install
```

9. **Compilar assets**
```bash
npm run build
```

10. **Iniciar servidor de desarrollo**
```bash
php artisan serve
```

La aplicación estará disponible en: `http://localhost:8000`

## 📝 Uso de Modelos

### Ejemplos de Uso

#### Crear un Alquiler
```php
$alquiler = Alquiler::create([
    'cliente_id' => 1,
    'user_id' => auth()->id(),
    'fecha_alquiler' => now(),
    'fecha_limite_devolucion' => now()->addDays(3),
    'dias_alquiler' => 3,
    'subtotal' => 150.00,
    'garantia' => 50.00,
    'total' => 150.00,
    'estado' => 'ACTIVO',
]);
```

#### Verificar Disponibilidad de Traje
```php
$traje = Traje::find(1);
if ($traje->estaDisponible()) {
    $traje->reducirStock(1);
}
```

#### Calcular Mora Automática
```php
$alquiler = Alquiler::find(1);
$alquiler->actualizarMora();
```

#### Buscar Clientes con Mora
```php
$clientesConMora = Cliente::whereHas('alquileres', function($query) {
    $query->where('estado', 'ACTIVO')->where('mora', '>', 0);
})->get();
```

#### Obtener Trajes Disponibles por Categoría
```php
$trajesDisponibles = Traje::disponible()
    ->where('categoria_id', 1)
    ->activo()
    ->get();
```

## 🔐 Seguridad

- Validación de datos en modelos
- Protección CSRF en formularios
- Autenticación de usuarios
- Control de acceso por roles (pendiente de implementar)

## 📈 Próximas Mejoras

- [ ] Implementar controladores RESTful
- [ ] Crear interfaces de usuario (vistas)
- [ ] Sistema de reportes y estadísticas
- [ ] Dashboard administrativo
- [ ] API REST documentada
- [ ] Autenticación y autorización completa
- [ ] Sistema de reservas
- [ ] Notificaciones automáticas
- [ ] Generación de comprobantes PDF
- [ ] Integración con pasarelas de pago

## 👨‍💻 Desarrollo

### Comandos Útiles

```bash
# Ver rutas
php artisan route:list

# Crear controlador
php artisan make:controller NombreController

# Crear modelo
php artisan make:model NombreModelo

# Crear seeder
php artisan make:seeder NombreSeeder

# Limpiar caché
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## 📄 Licencia

MIT License

## 👥 Contribuciones

Proyecto en desarrollo activo. Las contribuciones son bienvenidas.

---

**Desarrollado con ❤️ para la preservación de las danzas peruanas**
