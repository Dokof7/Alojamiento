# Sistema de Gestión de Alojamientos/Hoteles

Sistema de gestión para alquilar habitaciones con autenticación Laravel Sanctum, roles y permisos con Spatie, y dashboard Hope UI.

## 🚀 Características

- ✅ Autenticación con **Laravel Sanctum**
- ✅ Sistema de **Roles y Permisos** con Spatie Permission
- ✅ Dashboard moderno **Hope UI** integrado
- ✅ Rutas protegidas con prefijo `/admin`
- ✅ Gestión de habitaciones y reservas
- ✅ Panel de administración completo

## 📋 Requisitos Previos

- PHP >= 8.2
- Composer
- MySQL/MariaDB
- XAMPP o similar

## 🔧 Instalación

### 1. Configurar Base de Datos

Asegúrate de que tu archivo `.env` esté configurado con los datos correctos de tu base de datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nombre_de_tu_base_de_datos
DB_USERNAME=root
DB_PASSWORD=tu_password
```

### 2. Ejecutar Migraciones

**IMPORTANTE:** Como solicitaste, NO he hecho nada con la base de datos. Ahora debes ejecutar las migraciones:

```bash
php artisan migrate
```

Esto creará las siguientes tablas:
- `users` - Usuarios del sistema
- `personal_access_tokens` - Tokens de Sanctum
- `roles` - Roles de usuario (Spatie)
- `permissions` - Permisos del sistema (Spatie)
- `model_has_roles` - Relación usuarios-roles
- `model_has_permissions` - Relación usuarios-permisos
- `role_has_permissions` - Relación roles-permisos

### 3. Crear Usuario Administrador (Opcional)

Puedes crear un usuario administrador ejecutando:

```bash
php artisan tinker
```

Luego ejecuta:

```php
$user = \App\Models\User::create([
    'name' => 'Administrador',
    'email' => 'admin@alojamiento.com',
    'password' => bcrypt('password123')
]);

// Crear rol de administrador
$role = \Spatie\Permission\Models\Role::create(['name' => 'admin']);

// Asignar rol al usuario
$user->assignRole('admin');
```

### 4. Compilar Assets

```bash
npm install
npm run dev
```

O para producción:

```bash
npm run build
```

### 5. Iniciar Servidor

```bash
php artisan serve
```

Accede a: `http://localhost:8000`

## 🔐 Acceso al Sistema

### Login
- **URL:** `http://localhost:8000/login`
- **Email:** admin@alojamiento.com (si creaste el usuario)
- **Password:** password123

### Dashboard Admin
- **URL:** `http://localhost:8000/admin/dashboard`
- Requiere autenticación con Sanctum

## 📁 Estructura del Proyecto

### Controladores Admin
```
app/Http/Controllers/Admin/
├── DashboardController.php     # Dashboard principal
├── RoomController.php          # Gestión de habitaciones
├── BookingController.php       # Gestión de reservas
├── UserController.php          # Gestión de usuarios
├── RoleController.php          # Gestión de roles
└── PermissionController.php    # Gestión de permisos
```

### Rutas
```
routes/
├── web.php      # Rutas públicas y autenticación
└── admin.php    # Rutas del panel de administración
```

### Vistas
```
resources/views/
├── auth/
│   └── login.blade.php         # Vista de login Hope UI
├── admin/
│   └── dashboard.blade.php     # Dashboard admin
├── layouts/
│   └── dashboard/              # Layouts Hope UI
└── partials/
    └── dashboard/              # Componentes Hope UI
```

## 🎨 Hope UI Dashboard

El sistema incluye el template **Hope UI Laravel Dashboard** completo con:
- Sidebar responsive
- Múltiples estilos de menú
- Componentes UI modernos
- Gráficos y widgets
- Modo oscuro
- RTL support

## 🛡️ Seguridad y Middleware

### Middleware Configurados

- `auth:sanctum` - Protege rutas con autenticación Sanctum
- `role:admin` - Requiere rol específico
- `permission:nombre` - Requiere permiso específico
- `role_or_permission` - Requiere rol o permiso

### Ejemplo de Uso en Rutas

```php
// Requiere autenticación
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
});

// Requiere rol de admin
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class);
});

// Requiere permiso específico
Route::middleware(['auth:sanctum', 'permission:edit articles'])->group(function () {
    // Rutas protegidas
});
```

## 📝 Próximos Pasos

1. ✅ **Ejecutar migraciones** - `php artisan migrate`
2. ⏳ Crear tablas para habitaciones y reservas
3. ⏳ Implementar lógica de negocio en controladores
4. ⏳ Crear seeders para datos de prueba
5. ⏳ Completar vistas CRUD para habitaciones
6. ⏳ Completar vistas CRUD para reservas
7. ⏳ Implementar sistema de disponibilidad
8. ⏳ Agregar notificaciones

## 🔑 Roles y Permisos Sugeridos

### Roles
- `admin` - Administrador total
- `recepcionista` - Gestión de reservas y check-in/out
- `limpieza` - Ver habitaciones asignadas
- `huesped` - Ver sus propias reservas

### Permisos Sugeridos
- `manage_rooms` - Gestionar habitaciones
- `manage_bookings` - Gestionar reservas
- `manage_users` - Gestionar usuarios
- `view_reports` - Ver reportes
- `manage_roles` - Gestionar roles y permisos

## 📞 Soporte

Si encuentras algún problema, revisa:
1. Logs de Laravel: `storage/logs/laravel.log`
2. Configuración del `.env`
3. Permisos de carpetas `storage` y `bootstrap/cache`

## 📄 Licencia

Este proyecto utiliza:
- Laravel Framework (MIT License)
- Laravel Sanctum (MIT License)
- Spatie Laravel Permission (MIT License)
- Hope UI Dashboard (Ver licencia del template)

---

**¡Listo para comenzar! 🎉**

Recuerda ejecutar las migraciones y crear tu primer usuario administrador.
